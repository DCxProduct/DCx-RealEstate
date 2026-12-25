<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Role;
use App\Models\ValuationBoundary;
use App\Models\ValuationImport;
use App\Models\ValuationRecord;
use App\Services\ValuationData;
use App\Services\ValuationImporter;
use App\Services\ValuationWorkflow;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ValuationManagementTest extends TestCase
{
    use DatabaseTransactions;

    private function admin(?array $permissions = null): Admin
    {
        if ($permissions === null) {
            $permissions = [];
            foreach (['valuations','valuation_boundaries','valuation_imports','valuation_review','valuation_publication'] as $module) {
                foreach (array_keys(config('admin_permissions.'.$module.'.routes')) as $action) $permissions[] = $module.'.'.$action;
            }
        }
        $role = new Role();
        $role->role = 'Valuation test';
        $role->permissions = json_encode($permissions);
        $role->save();
        $admin = new Admin();
        $admin->name = 'Valuation test';
        $admin->email = 'valuation-'.bin2hex(random_bytes(8)).'@example.test';
        $admin->password = 'unused-no-login';
        $admin->role = $role->id;
        $admin->save();
        $this->actingAs($admin, 'admin');
        return $admin;
    }

    private function record(array $overrides = []): array
    {
        return array_merge(['latitude'=>11.55,'longitude'=>104.92,'rate_usd_sqm'=>123.45,'year'=>2026,
            'property_type'=>'Valuation Test Land','case_number'=>'test-'.bin2hex(random_bytes(6)),
            'address'=>'Test record; not real inventory','market_value_usd'=>12345,'land_area_sqm'=>100,'source'=>'Automated test'], $overrides);
    }

    private function row(array $overrides = []): ValuationRecord
    {
        $payload = $this->record($overrides);
        return ValuationRecord::create(['data'=>$payload,'fingerprint'=>app(ValuationData::class)->fingerprint($payload),'status'=>'draft']);
    }

    private function transition(ValuationRecord $item, string $operation, array $extra = [])
    {
        $item->refresh();
        $group = in_array($operation,['review','reject']) ? 'valuation-review' : 'valuation-publication';
        return $this->post(route('admin.'.$group.'.'.$operation,['kind'=>'records','id'=>$item->id]),['version'=>$item->version]+$extra);
    }

    public function test_admin_pages_render_with_the_existing_layout(): void
    {
        $this->admin();
        foreach (['admin.valuations.index','admin.valuations.create','admin.valuation-boundaries.index','admin.valuation-boundaries.create',
            'admin.valuation-imports.index','admin.valuation-imports.create','admin.valuation-review.index','admin.valuation-publication.index'] as $name) {
            $this->get(route($name))->assertOk()->assertSee('admin-sidebar',false);
        }
        $item = $this->row();
        $this->get(route('admin.valuations.edit',['id'=>$item->id]))->assertOk();
        $this->get(route('admin.valuations.show',['id'=>$item->id]))->assertOk();
        // Combining navigation must leave every restricted role a usable entry.
        foreach (['valuations'=>'admin.valuations.index', 'valuation_boundaries'=>'admin.valuation-boundaries.index',
            'valuation_imports'=>'admin.valuation-imports.index', 'valuation_review'=>'admin.valuation-review.index',
            'valuation_publication'=>'admin.valuation-publication.index'] as $module=>$entry) {
            $this->admin([$module.'.view']);
            $dashboard = $this->get(route('admin.dashboard'))->assertOk();
            $document = new \DOMDocument();
            @$document->loadHTML($dashboard->getContent());
            $xpath = new \DOMXPath($document);
            $links = $xpath->query('//*[@id="admin-sidebar"]//a[@data-valuation-workspace]');
            $this->assertSame(1, $links->length);
            $this->assertSame(route($entry), $links->item(0)->getAttribute('href'));
            $this->get($links->item(0)->getAttribute('href'))->assertOk();
            if ($module !== 'valuations') $this->get(route('admin.valuations.index'))->assertRedirect(route('admin.dashboard'));
        }
    }

    public function test_manual_forms_save_without_source_and_keep_existing_provenance(): void
    {
        $actor = $this->admin();
        $record = $this->record();
        unset($record['source']);
        $geometry = ['type'=>'Polygon','coordinates'=>[[[104,11],[104.1,11],[104.1,11.1],[104,11]]]];
        foreach ([
            ['records', 'admin.valuations.', ValuationRecord::class, $record],
            ['boundaries', 'admin.valuation-boundaries.', ValuationBoundary::class,
                ['name'=>'Manual source-free boundary', 'geometry'=>json_encode($geometry)]],
        ] as [$kind, $prefix, $model, $payload]) {
            $this->get(route($prefix.'create'))->assertOk()->assertDontSee('id="va-source"', false);
            $listing = $this->get(route($prefix.'index'))->assertOk();
            $document = new \DOMDocument();
            @$document->loadHTML($listing->getContent());
            $this->assertSame(0, (new \DOMXPath($document))->query('//select[@name="status"]/option[@value="rejected"]')->length);
            $this->post(route($prefix.'store'),$payload)->assertSessionHasNoErrors();
            $item = $model::latest('id')->firstOrFail();
            $this->assertSame('Admin entry',$item->data['source']);
            $workflow = app(ValuationWorkflow::class);
            foreach (['submit','review','publish'] as $operation) {
                $item = $workflow->act($kind,$item->id,$item->version,$operation,$actor->id);
            }
            $endpoint = $kind === 'records' ? '/land-price-map/data' : '/land-price-map/parcels';
            $frontend = $this->get($endpoint)->assertOk();
            if ($kind === 'records') {
                $this->assertContains('Admin entry',$frontend->json('meta.sources'));
            } else {
                $feature = collect($frontend->json('features'))->firstWhere('properties.name',$payload['name']);
                $this->assertNotNull($feature);
                $this->assertSame($geometry,$feature['geometry']);
            }

            // Existing integrations can still supply attribution; omitting it on edit preserves it.
            $this->post(route($prefix.'store'),$payload+['source'=>'Original imported dataset'])->assertSessionHasNoErrors();
            $existing = $model::latest('id')->firstOrFail();
            $this->get(route($prefix.'edit',$existing->id))->assertOk()->assertDontSee('id="va-source"',false);
            $this->put(route($prefix.'update',$existing->id),$payload+['version'=>$existing->version])->assertSessionHasNoErrors();
            $this->assertSame('Original imported dataset',$existing->fresh()->data['source']);
        }
    }

    public function test_review_publish_amend_archive_and_restore_keep_public_snapshots_safe(): void
    {
        $this->admin();
        $payload = $this->record();
        $this->post(route('admin.valuations.store'),$payload+['submit_review'=>1])->assertRedirect(route('admin.valuations.index'))->assertSessionHasNoErrors();
        $item = ValuationRecord::latest('id')->firstOrFail();
        $this->assertSame('pending_review',$item->status);
        $this->get(route('admin.valuation-review.index'))->assertOk()->assertDontSee('Return for correction');
        $this->get('/land-price-map/data')->assertDontSee($payload['case_number']);
        $this->transition($item,'publish')->assertSessionHasErrors('workflow');
        $this->transition($item,'review')->assertSessionHasNoErrors();
        $this->transition($item,'publish')->assertSessionHasNoErrors();
        $before = $this->get('/land-price-map/data')->assertOk()->assertSee($payload['case_number']);
        $publicRows = $before->json('rows');
        $publicIndex = array_search($payload['case_number'],array_column($publicRows,5),true);
        $this->assertNotFalse($publicIndex);
        $this->assertSame('Automated test',$before->json('meta.sources')[$before->json('meta.sourceIndices')[$publicIndex]]);
        $etag = $before->headers->get('ETag');

        $item->refresh();
        $changed = array_merge($payload,['rate_usd_sqm'=>234.56]);
        $this->put(route('admin.valuations.update',['id'=>$item->id]),$changed+['version'=>$item->version])->assertSessionHasNoErrors();
        $item->refresh();
        $this->assertSame('draft',$item->status);
        $this->assertSame(123.45,$item->published_data['rate_usd_sqm']);
        $this->withHeader('If-None-Match',$etag)->get('/land-price-map/data')->assertStatus(304);
        $this->flushHeaders();
        $this->transition($item,'publish')->assertSessionHasErrors('workflow');
        $this->post(route('admin.valuations.submit',['id'=>$item->id]),['version'=>$item->version])->assertSessionHasNoErrors();
        $this->transition($item,'reject')->assertSessionHasErrors('workflow');
        $this->transition($item,'reject',['note'=>'Confirm the source date'])->assertSessionHasNoErrors();
        $item->refresh();
        $this->post(route('admin.valuations.submit',['id'=>$item->id]),['version'=>$item->version])->assertSessionHasNoErrors();
        $this->transition($item,'review')->assertSessionHasNoErrors();
        $this->transition($item,'publish')->assertSessionHasNoErrors();
        $after = $this->withHeader('If-None-Match',$etag)->get('/land-price-map/data')->assertOk();
        $this->assertNotSame($etag,$after->headers->get('ETag'));
        $this->flushHeaders();
        $this->assertSame(234.56,$item->fresh()->published_data['rate_usd_sqm']);

        $item->refresh();
        $this->delete(route('admin.valuations.archive',['id'=>$item->id]),['version'=>$item->version])->assertSessionHasNoErrors()
            ->assertSessionHas('success','Moved to Trash. You can restore this item later.');
        $this->assertSoftDeleted('valuation_records',['id'=>$item->id]);
        $this->get(route('admin.valuations.index'))->assertOk()->assertDontSee('href="'.route('admin.valuations.show',$item->id).'"',false);
        $this->get(route('admin.valuations.index',['status'=>'archived','q'=>$payload['case_number']]))->assertOk()
            ->assertSee('Deleted valuations')->assertSee('Restore')->assertSee($payload['case_number']);
        $this->get('/land-price-map/data')->assertDontSee($payload['case_number']);
        $item = ValuationRecord::withTrashed()->findOrFail($item->id);
        $deletedPayload = $item->data;
        $this->post(route('admin.valuations.restore',['id'=>$item->id]),['version'=>$item->version])->assertSessionHasNoErrors();
        $this->assertNotSoftDeleted('valuation_records',['id'=>$item->id]);
        $this->assertSame($deletedPayload,$item->fresh()->data);
        $this->assertSame('draft',$item->fresh()->status);
        $this->assertNull($item->fresh()->published_data);
        $this->get('/land-price-map/data')->assertDontSee($payload['case_number']);
    }

    public function test_editor_and_readonly_roles_cannot_review_publish_or_import(): void
    {
        $this->admin(['valuations.view','valuations.create','valuations.update']);
        $item = $this->row();
        $this->transition($item,'review')->assertRedirect(route('admin.dashboard'));
        $this->transition($item,'publish')->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.valuation-imports.create'))->assertRedirect(route('admin.dashboard'));
        $this->assertNull($item->fresh()->published_data);
        $this->admin(['valuations.view']);
        $this->post(route('admin.valuations.store'),$this->record())->assertRedirect(route('admin.dashboard'));
        $this->delete(route('admin.valuations.archive',['id'=>$item->id]),['version'=>1])->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.valuations.index'))->assertOk()->assertDontSee('Create valuation');
    }

    public function test_stale_edits_do_not_overwrite_a_newer_version(): void
    {
        $this->admin();
        $item = $this->row();
        $this->put(route('admin.valuations.update',['id'=>$item->id]),$item->data+['version'=>1])->assertSessionHasNoErrors();
        $this->put(route('admin.valuations.update',['id'=>$item->id]),array_merge($item->data,['rate_usd_sqm'=>999,'version'=>1]))->assertSessionHasErrors('workflow');
        $this->assertSame(123.45,$item->fresh()->data['rate_usd_sqm']);
    }

    public function test_csv_preview_deduplication_and_batch_review_publication(): void
    {
        $this->admin();
        $case = 'import-'.bin2hex(random_bytes(6));
        $csv = "latitude,longitude,rate_usd_sqm,year,property_type,case_number,address,market_value_usd,land_area_sqm\n11.5,104.9,250,2025,Test Land,$case,Test address,25000,100\n11.5,104.9,250,2025,Test Land,$case,Test address,25000,100\n";
        $this->post(route('admin.valuation-imports.stage'),['kind'=>'records','source_name'=>'CSV test',
            'file'=>UploadedFile::fake()->createWithContent('sample.csv',$csv)])->assertSessionHasNoErrors();
        $import = ValuationImport::latest('id')->firstOrFail();
        $this->assertSame(1,$import->summary['accepted']);
        $this->assertSame(1,$import->summary['duplicates']);
        $this->assertSame(0,ValuationRecord::where('import_id',$import->id)->count());
        $this->get(route('admin.valuation-imports.show',$import->id))->assertOk()->assertSee('Preview first 5 accepted items');
        $this->post(route('admin.valuation-imports.commit',$import->id))->assertSessionHasNoErrors();
        $this->post(route('admin.valuation-imports.commit',$import->id))->assertSessionHasErrors('file');
        $this->assertSame(1,ValuationRecord::where('import_id',$import->id)->count());
        $this->get('/land-price-map/data')->assertDontSee($case);
        $this->post(route('admin.valuation-imports.submit',$import->id))->assertSessionHasNoErrors();
        $this->post(route('admin.valuation-review.batch',$import->id),['note'=>'Checked sample'])->assertSessionHasNoErrors();
        $this->post(route('admin.valuation-publication.batch',$import->id))->assertSessionHasNoErrors();
        $this->get('/land-price-map/data')->assertSee($case);
        $this->post(route('admin.valuation-imports.stage'),['kind'=>'records','source_name'=>'CSV test',
            'file'=>UploadedFile::fake()->createWithContent('same-file.csv',$csv)])->assertSessionHasErrors('file');
    }

    public function test_invalid_import_is_atomic_and_geojson_kml_formats_are_supported(): void
    {
        $actor = $this->admin();
        $importer = app(ValuationImporter::class);
        $before = ValuationImport::count();
        $invalid = json_encode(['records'=>[$this->record(),$this->record(['latitude'=>100])]]);
        $this->post(route('admin.valuation-imports.stage'),['kind'=>'records','source_name'=>'Invalid test',
            'file'=>UploadedFile::fake()->createWithContent('invalid.json',$invalid)])->assertSessionHasErrors('file');
        $this->assertSame($before,ValuationImport::count());
        $this->post(route('admin.valuation-imports.stage'),['kind'=>'records','source_name'=>'Invalid legacy test',
            'file'=>UploadedFile::fake()->createWithContent('bad-legacy.json','{"types":"Land","rows":[[]]}')])->assertSessionHasErrors('file');
        $this->assertSame($before,ValuationImport::count());
        $ring = [[104,11],[104.1,11],[104.1,11.1],[104,11]];
        $geojson = json_encode(['type'=>'FeatureCollection','features'=>[['type'=>'Feature','properties'=>['name'=>'Test boundary'],
            'geometry'=>['type'=>'Polygon','coordinates'=>[$ring]]]]]);
        $import = $importer->stage($geojson,'test.geojson','boundaries','GeoJSON test',$actor->id);
        $importer->commit($import->id,$actor->id);
        $boundary = ValuationBoundary::where('import_id',$import->id)->firstOrFail();
        $workflow = app(ValuationWorkflow::class);
        foreach (['submit','review','publish'] as $operation) $boundary = $workflow->act('boundaries',$boundary->id,$boundary->version,$operation,$actor->id);
        $this->get('/land-price-map/parcels')->assertSee('Test boundary');
        $geometry = $boundary->data['geometry'];
        $this->delete(route('admin.valuation-boundaries.archive',$boundary->id),['version'=>$boundary->version])->assertSessionHasNoErrors();
        $this->assertSoftDeleted('valuation_boundaries',['id'=>$boundary->id]);
        $this->get('/land-price-map/parcels')->assertDontSee('Test boundary');
        $this->get(route('admin.valuation-boundaries.index',['status'=>'archived']))->assertOk()->assertSee('Deleted boundaries')->assertSee('Restore');
        $boundary = ValuationBoundary::withTrashed()->findOrFail($boundary->id);
        $this->post(route('admin.valuation-boundaries.restore',$boundary->id),['version'=>$boundary->version])->assertSessionHasNoErrors();
        $this->assertNotSoftDeleted('valuation_boundaries',['id'=>$boundary->id]);
        $this->assertSame($geometry,$boundary->fresh()->data['geometry']);
        $this->assertNull($boundary->fresh()->published_data);
        $this->get('/land-price-map/parcels')->assertDontSee('Test boundary');
        $kml = '<kml xmlns="http://www.opengis.net/kml/2.2"><Document><Placemark><name>KML test</name><Polygon><outerBoundaryIs><LinearRing><coordinates>104,11 104.1,11 104.1,11.1 104,11</coordinates></LinearRing></outerBoundaryIs></Polygon></Placemark></Document></kml>';
        $this->assertCount(1,$importer->parse($kml,'kml','boundaries','KML test'));
        $legacy = ['types'=>['Land'],'rows'=>[[11.5,104.9,250.0,0,0,' Case ',' Original address ',0,100]]];
        $normalized = $importer->parse(json_encode($legacy),'json','records','Legacy source');
        $this->assertSame(' Case ',$normalized[0]['case_number']);
        $this->assertSame(' Original address ',$normalized[0]['address']);
    }

    public function test_bulk_publication_excludes_records_amended_after_review(): void
    {
        $actor = $this->admin();
        $importer = app(ValuationImporter::class);
        $import = $importer->stage(json_encode([$this->record(),$this->record()]),'batch.json','records','Batch test',$actor->id);
        $importer->commit($import->id,$actor->id);
        $workflow = app(ValuationWorkflow::class);
        $workflow->batch($import->id,'submit',$actor->id);
        $workflow->batch($import->id,'review',$actor->id);
        $item = ValuationRecord::where('import_id',$import->id)->firstOrFail();
        $workflow->act('records',$item->id,$item->version,'update',$actor->id,array_merge($item->data,['rate_usd_sqm'=>900]));
        $this->assertSame(1,$workflow->batch($import->id,'publish',$actor->id));
        $this->assertNull($item->fresh()->published_data);
    }
}
