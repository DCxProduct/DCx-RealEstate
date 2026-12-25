<?php

namespace App\Http\Controllers;

use App\Models\ValuationImport;
use App\Services\ValuationData;
use App\Services\ValuationImporter;
use App\Services\ValuationWorkflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ValuationAdminController extends Controller
{
    public function __construct(private ValuationData $data, private ValuationWorkflow $workflow) {}

    private function routeName(string $kind, string $action): string
    {
        return 'admin.'.($kind === 'records' ? 'valuations' : 'valuation-boundaries').'.'.$action;
    }

    private function query(Request $request, string $kind)
    {
        $request->validate(['q' => 'nullable|string|max:200',
            'status' => 'nullable|in:draft,pending_review,reviewed,published,rejected,archived',
            'import_id' => 'nullable|integer|min:1']);
        $model = $this->data->model($kind);
        $query = $request->input('status') === 'archived' ? $model::onlyTrashed() : $model::query();
        if (in_array($request->input('status'), ['draft', 'pending_review', 'reviewed', 'published', 'rejected'], true)) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('import_id')) $query->where('import_id', (int) $request->input('import_id'));
        if ($request->filled('q')) {
            $operator = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $term = '%'.mb_substr($request->input('q'), 0, 200).'%';
            $query->where(function ($query) use ($operator, $term, $kind) {
                $query->where('data->source', $operator, $term);
                foreach ($kind === 'records' ? ['case_number', 'address', 'property_type'] : ['name'] as $field) {
                    $query->orWhere('data->'.$field, $operator, $term);
                }
            });
        }
        return $query;
    }

    public function index(Request $request, string $kind)
    {
        return view('admin.valuations.index', ['kind' => $kind, 'items' => $this->query($request, $kind)->latest('id')->paginate(25)->withQueryString(),
            'routePrefix' => $this->routeName($kind, '')]);
    }

    public function create(string $kind)
    {
        $this->data->model($kind);
        return view('admin.valuations.form', ['kind' => $kind, 'item' => null, 'readonly' => false, 'routePrefix' => $this->routeName($kind, ''), 'events' => collect()]);
    }

    public function show(int $id, string $kind)
    {
        return $this->form($kind, $id, true);
    }

    public function edit(int $id, string $kind)
    {
        return $this->form($kind, $id, false);
    }

    private function form(string $kind, int $id, bool $readonly)
    {
        $model = $this->data->model($kind);
        $item = $model::withTrashed()->findOrFail($id);
        $events = DB::table('valuation_events')->where(function ($query) use ($kind, $id, $item) {
            $query->where(fn ($query) => $query->where('kind', $kind)->where('item_id', $id));
            if ($item->import_id) $query->orWhere(fn ($query) => $query->where('kind', 'imports')->where('item_id', $item->import_id));
        })->latest('id')->limit(30)->get();
        return view('admin.valuations.form', compact('kind', 'item', 'readonly', 'events') + ['routePrefix' => $this->routeName($kind, '')]);
    }

    private function payload(Request $request, string $kind, array $previous = []): array
    {
        // Manual forms do not ask for source. Keep existing provenance on edits;
        // newly entered records receive an accurate, neutral source label.
        $source = $request->filled('source') ? $request->input('source') : ($previous['source'] ?? 'Admin entry');
        if ($kind === 'records') {
            $payload = $this->data->record(array_merge($request->all(), ['source'=>$source]));
            if (isset($previous['_submission'])) $payload['_submission'] = $previous['_submission'];
            return $payload;
        }
        $request->validate(['geometry' => 'required|string|max:2000000']);
        try {
            $geometry = json_decode($request->input('geometry', ''), true, 64, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw ValidationException::withMessages(['geometry' => 'Enter valid GeoJSON geometry, including type and coordinates.']);
        }
        return $this->data->boundary(['name' => $request->input('name'), 'source' => $source,
            'geometry' => $geometry, 'properties' => $previous['properties'] ?? []]);
    }

    public function store(Request $request, string $kind)
    {
        $payload = $this->payload($request, $kind);
        $model = $this->data->model($kind);
        DB::transaction(function () use ($request, $payload, $model, $kind) {
            $item = $model::create(['data' => $payload, 'fingerprint' => $this->data->fingerprint($payload),
                'status' => $request->boolean('submit_review') ? 'pending_review' : 'draft',
                'created_by' => auth('admin')->id(), 'updated_by' => auth('admin')->id()]);
            $this->data->event($kind, $item->id, 'created', auth('admin')->id(), ['status' => $item->status, 'data' => $payload]);
        });
        return redirect()->route($this->routeName($kind, 'index'))->with('success', 'Saved. Only reviewed and published versions appear on the public map.');
    }

    public function update(Request $request, int $id, string $kind)
    {
        $model = $this->data->model($kind);
        $item = $model::findOrFail($id);
        $payload = $this->payload($request, $kind, $item->data);
        $version = $request->validate(['version' => 'required|integer|min:1'])['version'];
        DB::transaction(function () use ($request, $kind, $id, $version, $payload) {
            $item = $this->workflow->act($kind, $id, $version, 'update', auth('admin')->id(), $payload);
            if ($request->boolean('submit_review')) $this->workflow->act($kind, $id, $item->version, 'submit', auth('admin')->id());
        });
        return redirect()->route($this->routeName($kind, 'index'))->with('success', 'Amendment saved. An existing public version stays unchanged until the amendment is reviewed and published.');
    }

    public function action(Request $request, int $id, string $kind, string $operation)
    {
        $values = $request->validate(['version' => 'required|integer|min:1', 'note' => 'nullable|string|max:4000']);
        $this->workflow->act($kind, $id, $values['version'], $operation, auth('admin')->id(), note: $values['note'] ?? null);
        return back()->with('success', match ($operation) {
            'archive' => 'Moved to Trash. You can restore this item later.',
            'restore' => 'Restored as a private draft. Review and publish again when ready.',
            default => ucfirst($operation).' completed.',
        });
    }

    public function queue(Request $request, string $queue)
    {
        $kind = in_array($request->input('kind'), ['records', 'boundaries'], true) ? $request->input('kind') : 'records';
        $request->merge(['status' => $queue === 'review' ? 'pending_review' : 'reviewed']);
        $items = $this->query($request, $kind)->latest('id')->paginate(25)->withQueryString();
        $imports = ValuationImport::where('status', 'committed')->where('kind', $kind)->latest('id')->get(['id', 'filename']);
        return view('admin.valuations.queue', compact('kind', 'queue', 'items', 'imports'));
    }

    public function imports()
    {
        return view('admin.valuations.imports', ['imports' => ValuationImport::latest('id')->paginate(20)]);
    }

    public function createImport()
    {
        return view('admin.valuations.import-create');
    }

    public function stageImport(Request $request, ValuationImporter $importer)
    {
        $values = $request->validate(['file' => 'required|file|max:20480', 'source_name' => 'required|string|max:255',
            'kind' => 'required|in:records,boundaries', 'keep_duplicates' => 'sometimes|boolean']);
        $file = $request->file('file');
        $import = $importer->stage(file_get_contents($file->getRealPath()), $file->getClientOriginalName(),
            $values['kind'], $values['source_name'], auth('admin')->id(), $request->boolean('keep_duplicates'));
        return redirect()->route('admin.valuation-imports.show', $import->id)->with('success', 'Validated preview ready. Nothing is public yet.');
    }

    public function showImport(int $id)
    {
        return view('admin.valuations.import-show', ['import' => ValuationImport::findOrFail($id)]);
    }

    public function commitImport(int $id, ValuationImporter $importer)
    {
        $importer->commit($id, auth('admin')->id());
        return redirect()->route('admin.valuation-imports.show', $id)->with('success', 'Imported as drafts. Submit the batch for review when ready.');
    }

    public function batch(Request $request, int $id, string $operation)
    {
        $values = $request->validate(['note' => 'nullable|string|max:4000']);
        $count = $this->workflow->batch($id, $operation, auth('admin')->id(), $values['note'] ?? null);
        return back()->with('success', $count.' eligible records processed. Edited, archived or ineligible versions were excluded.');
    }

    public function template()
    {
        $headers = ['latitude', 'longitude', 'rate_usd_sqm', 'year', 'property_type', 'case_number', 'address', 'market_value_usd', 'land_area_sqm'];
        return response()->streamDownload(function () use ($headers) {
            $output = fopen('php://output', 'w');
            fputcsv($output, $headers, escape: '');
            fclose($output);
        }, 'valuation-import-template.csv', ['Content-Type' => 'text/csv; charset=utf-8']);
    }
}
