<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\ValuationImport;
use App\Services\ValuationData;
use App\Services\ValuationImporter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BootstrapValuations extends Command
{
    protected $signature = 'valuations:bootstrap {--grant-role= : Existing role to receive valuation management permissions} {--actor= : Administrator recording the migration}';
    protected $description = 'Transfer the previously public LK valuation files into PostgreSQL without changing public visibility';

    public function handle(ValuationImporter $importer, ValuationData $data): int
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            $this->error('Configure the PostgreSQL connection before transferring the valuation dataset.');
            return self::FAILURE;
        }
        $role = $this->option('grant-role') ? Role::findOrFail($this->option('grant-role')) : null;
        $actor = $this->option('actor') ? (int) $this->option('actor') : null;
        if ($actor && !\App\Models\Admin::whereKey($actor)->exists()) {
            $this->error('The specified administrator does not exist.');
            return self::FAILURE;
        }
        DB::transaction(function () use ($importer, $data, $role, $actor) {
            foreach (['records' => 'valuations.json', 'boundaries' => 'parcels.geojson'] as $kind => $filename) {
                if (ValuationImport::where('kind', $kind)->where('metadata->previously_public', true)->exists()) {
                    $this->line($filename.': initial transfer already completed; use Admin for subsequent changes.');
                    continue;
                }
                $contents = file_get_contents(resource_path('data/valuation-map/'.$filename));
                if (ValuationImport::where('fingerprint', hash('sha256', $contents))->exists()) {
                    $this->line($filename.': already transferred; existing records were left unchanged.');
                    continue;
                }
                $import = $importer->stage($contents, $filename, $kind, 'LK Valuation', $actor, true);
                $metadata = json_decode($contents, true, 64, JSON_THROW_ON_ERROR);
                $import->update(['metadata' => ['previously_public' => true, 'original_metadata' => $metadata['meta'] ?? null,
                    'migration_note' => 'Preserved public visibility when transferring the existing approved public files.']]);
                unset($metadata);
                $importer->commit($import->id, $actor);
                $model = $data->model($kind);
                $count = $model::where('import_id', $import->id)->update(['published_data' => DB::raw('data'), 'status' => 'published',
                    'review_note' => 'Previously public source dataset transferred without changing its visibility.',
                    'reviewed_by' => $actor, 'reviewed_at' => now(), 'published_by' => $actor, 'published_at' => now()]);
                $data->changed();
                $data->event('imports', $import->id, 'initial_public_transfer', $actor, ['count' => $count]);
                $this->info($filename.': '.$count.' items transferred and preserved as public.');
            }
            if ($role) {
                $permissions = json_decode($role->permissions ?? '[]', true) ?: [];
                foreach (['valuations', 'valuation_boundaries', 'valuation_imports', 'valuation_review', 'valuation_publication'] as $module) {
                    foreach (array_keys(config('admin_permissions.'.$module.'.routes')) as $action) $permissions[] = $module.'.'.$action;
                }
                $role->permissions = json_encode(array_values(array_unique($permissions)), JSON_THROW_ON_ERROR);
                $role->save();
                $data->event('permissions', $role->id, 'valuation_access_granted', $actor, ['role_id' => $role->id]);
                $this->info('Valuation permissions added only to role #'.$role->id.'.');
            }
        });
        return self::SUCCESS;
    }
}
