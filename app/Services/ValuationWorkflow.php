<?php

namespace App\Services;

use App\Models\ValuationImport;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ValuationWorkflow
{
    public function __construct(private ValuationData $data) {}

    public function act(string $kind, int $id, int $version, string $action, ?int $actor, ?array $payload = null, ?string $note = null, array $actorContext = [])
    {
        return DB::transaction(function () use ($kind, $id, $version, $action, $actor, $payload, $note, $actorContext) {
            $model = $this->data->model($kind);
            $query = $action === 'restore' ? $model::withTrashed() : $model::query();
            $item = $query->lockForUpdate()->findOrFail($id);
            if ($item->version !== $version) $this->invalid('This record changed after you opened it. Reload the page before continuing.');
            $before = ['status' => $item->status, 'version' => $item->version];
            switch ($action) {
                case 'update':
                    $before['data'] = $item->data;
                    $item->data = $payload;
                    $item->fingerprint = $this->data->fingerprint($payload);
                    $item->status = 'draft';
                    $item->reviewed_by = null;
                    $item->reviewed_at = null;
                    $item->review_note = null;
                    break;
                case 'submit':
                    if (!in_array($item->status, ['draft', 'rejected'], true)) $this->invalid('Only a draft or rejected amendment can be submitted for review.');
                    $item->status = 'pending_review';
                    break;
                case 'review':
                case 'reject':
                    if ($item->status !== 'pending_review') $this->invalid('Only records awaiting review can be reviewed.');
                    if ($action === 'reject' && !trim($note ?? '')) $this->invalid('Enter a reason when returning a record for correction.');
                    $item->status = $action === 'review' ? 'reviewed' : 'rejected';
                    $item->reviewed_by = $actor;
                    $item->reviewed_at = now();
                    $item->review_note = $note;
                    break;
                case 'publish':
                    if ($item->status !== 'reviewed') $this->invalid('Review and approve this version before publishing it.');
                    $item->published_data = $item->data;
                    $item->status = 'published';
                    $item->published_by = $actor;
                    $item->published_at = now();
                    $this->data->changed();
                    break;
                case 'unpublish':
                    if ($item->published_data === null) $this->invalid('This record is not currently public.');
                    $item->published_data = null;
                    $item->status = 'draft';
                    $item->reviewed_by = null;
                    $item->reviewed_at = null;
                    $item->review_note = null;
                    $this->data->changed();
                    break;
                case 'archive':
                    if ($item->published_data !== null) $this->data->changed();
                    $item->delete();
                    break;
                case 'restore':
                    if (!$item->trashed()) $this->invalid('Only archived records can be restored.');
                    $item->published_data = null;
                    $item->status = 'draft';
                    $item->reviewed_by = null;
                    $item->reviewed_at = null;
                    $item->review_note = null;
                    $item->restore();
                    break;
                default:
                    abort(404);
            }
            $item->version++;
            $item->updated_by = $actor;
            $item->save();
            $this->data->event($kind, $item->id, $action, $actor, ['before' => $before,
                'status' => $item->status, 'version' => $item->version, 'note' => $note,
                'data' => $action === 'update' ? $payload : null] + $actorContext);
            return $item;
        }, 3);
    }

    public function batch(int $importId, string $action, int $actor, ?string $note = null): int
    {
        return DB::transaction(function () use ($importId, $action, $actor, $note) {
            $import = ValuationImport::lockForUpdate()->findOrFail($importId);
            if ($import->status !== 'committed') $this->invalid('Commit the import before submitting it for review.');
            $from = match ($action) { 'submit' => 'draft', 'review' => 'pending_review', 'publish' => 'reviewed', default => abort(404) };
            $to = match ($action) { 'submit' => 'pending_review', 'review' => 'reviewed', 'publish' => 'published' };
            $values = ['status' => $to, 'version' => DB::raw('version + 1'), 'updated_at' => now(), 'updated_by' => $actor];
            if ($action === 'review') $values += ['reviewed_by' => $actor, 'reviewed_at' => now(), 'review_note' => $note];
            if ($action === 'publish') $values += ['published_data' => DB::raw('data'), 'published_at' => now(), 'published_by' => $actor];
            $model = $this->data->model($import->kind);
            $count = $model::where('import_id', $importId)->where('status', $from)->update($values);
            if ($action === 'publish' && $count) $this->data->changed();
            $this->data->event('imports', $importId, 'batch_'.$action, $actor, ['count' => $count, 'note' => $note]);
            return $count;
        }, 3);
    }

    private function invalid(string $message): never
    {
        throw ValidationException::withMessages(['workflow' => $message]);
    }
}
