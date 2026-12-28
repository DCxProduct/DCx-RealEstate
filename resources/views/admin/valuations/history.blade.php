@php
    $historyActions = [
        'created'=>'Created', 'update'=>'Details updated', 'submit'=>'Submitted for review',
        'review'=>'Review approved', 'reject'=>'Returned for correction', 'publish'=>'Published',
        'unpublish'=>'Unpublished', 'archive'=>'Moved to Trash', 'restore'=>'Restored as draft',
        'staged'=>'Import file validated', 'committed'=>'Imported as drafts',
        'batch_submit'=>'Import batch submitted for review', 'batch_review'=>'Import batch approved',
        'batch_publish'=>'Import batch published', 'initial_public_transfer'=>'Original data imported',
    ];
    $historyStatuses = ['draft'=>'Draft', 'pending_review'=>'Pending review', 'reviewed'=>'Reviewed',
        'published'=>'Published', 'rejected'=>'Returned for correction', 'archived'=>'Deleted'];
    $historyFields = ['case_number'=>'Case number', 'name'=>'Boundary name', 'property_type'=>'Property type',
        'latitude'=>'Latitude', 'longitude'=>'Longitude', 'rate_usd_sqm'=>'Land rate', 'year'=>'Valuation year',
        'market_value_usd'=>'Market valuation', 'land_area_sqm'=>'Land area', 'address'=>'Address', 'source'=>'Source'];
    $historyMetrics = ['received'=>'Rows received', 'accepted'=>'Accepted rows', 'duplicates'=>'Duplicate rows',
        'inserted'=>'Imported records', 'count'=>'Records processed'];
    $historyValue = static function ($field, $value) {
        if ($value === null || $value === '') return '—';
        if (!is_scalar($value)) return 'Updated';
        if ($field === 'year' && (int) $value === 0) return 'Unknown';
        if (is_numeric($value)) {
            if (in_array($field, ['rate_usd_sqm', 'market_value_usd'], true)) {
                return '$'.number_format((float) $value, 2).($field === 'rate_usd_sqm' ? ' / m²' : '');
            }
            if ($field === 'land_area_sqm') return rtrim(rtrim(number_format((float) $value, 2, '.', ','), '0'), '.').' m²';
        }
        return (string) $value;
    };
@endphp
<section class="bg-white card-box border-20 va-panel va-history" aria-labelledby="valuation-history-title">
    <h2 id="valuation-history-title">{{ __('Change history') }}</h2>
    <p class="va-help">{{ __('Recent activity, with readable changes and review notes.') }}</p>
    @forelse($events as $event)
        @php
            $historyDetails = json_decode($event->details ?? '{}', true);
            $historyDetails = is_array($historyDetails) ? $historyDetails : [];
            $oldData = data_get($historyDetails, 'before.data', []);
            $newData = $historyDetails['data'] ?? [];
            $oldData = is_array($oldData) ? $oldData : [];
            $newData = is_array($newData) ? $newData : [];
            $oldStatus = $event->action === 'restore' ? 'archived' : data_get($historyDetails, 'before.status');
            $newStatus = $event->action === 'archive' ? 'archived' : ($historyDetails['status'] ?? null);
            $oldVersion = data_get($historyDetails, 'before.version');
            $newVersion = $historyDetails['version'] ?? null;
            $historyNote = $historyDetails['note'] ?? null;
            $historyDate = \Carbon\Carbon::parse($event->created_at);
            $fieldChanges = [];
            foreach ($historyFields as $field => $label) {
                if (array_key_exists($field, $newData) && (!array_key_exists($field, $oldData) || $oldData[$field] !== $newData[$field])) {
                    $fieldChanges[$field] = $label;
                }
            }
            $geometryChanged = array_key_exists('geometry', $newData) && ($oldData['geometry'] ?? null) !== $newData['geometry'];
        @endphp
        <details class="va-history-event">
            <summary>
                <span class="va-history-dot" aria-hidden="true"></span>
                <span class="va-history-heading">
                    <strong>{{ __($historyActions[$event->action] ?? ucwords(str_replace('_', ' ', $event->action))) }}</strong>
                    <span class="va-history-meta"><time datetime="{{ $historyDate->toIso8601String() }}">{{ $historyDate->format('d M Y · H:i') }}</time> · {{ ($historyDetails['actor_type'] ?? '') === 'user' ? 'User #'.($historyDetails['user_id'] ?? '') : ($event->actor_id !== null ? 'Admin #'.$event->actor_id : __('System')) }}@if($event->kind === 'imports') {{ __('· Import batch #') }}{{ $event->item_id }}@endif</span>
                </span>
                @if(is_string($newStatus))<span class="va-status" data-status="{{ $newStatus }}">{{ __($historyStatuses[$newStatus] ?? ucwords(str_replace('_', ' ', $newStatus))) }}</span>@endif
            </summary>
            <div class="va-history-content">
                <dl class="va-history-facts">
                    @if(is_string($newStatus))
                    <div><dt>{{ __('Status') }}</dt><dd>@if(is_string($oldStatus)){{ __($historyStatuses[$oldStatus] ?? ucwords(str_replace('_', ' ', $oldStatus))) }} <span aria-label="{{ __('changed to') }}">→</span> @endif{{ __($historyStatuses[$newStatus] ?? ucwords(str_replace('_', ' ', $newStatus))) }}</dd></div>
                    @endif
                    @if(is_numeric($newVersion))<div><dt>{{ __('Version') }}</dt><dd>@if(is_numeric($oldVersion)){{ $oldVersion }} → @endif{{ $newVersion }}</dd></div>@endif
                    @foreach($historyMetrics as $key=>$label)
                        @if(isset($historyDetails[$key]) && is_numeric($historyDetails[$key]))<div><dt>{{ __($label) }}</dt><dd>{{ number_format((float) $historyDetails[$key]) }}</dd></div>@endif
                    @endforeach
                </dl>
                @if(is_string($historyNote) && trim($historyNote) !== '')<p class="va-history-note"><strong>{{ __('Note') }}</strong><span>{{ $historyNote }}</span></p>@endif
                @if($fieldChanges)
                <div class="va-history-table-wrap"><table class="va-history-table">
                    <caption class="visually-hidden">{{ $oldData ? __('Changed fields') : __('Recorded details') }}</caption>
                    <thead><tr><th scope="col">{{ __('Field') }}</th>@if($oldData)<th scope="col">{{ __('Previous') }}</th>@endif<th scope="col">{{ $oldData ? __('Updated') : __('Value') }}</th></tr></thead>
                    <tbody>@foreach($fieldChanges as $field=>$label)<tr><th scope="row">{{ __($label) }}</th>@if($oldData)<td>{{ $historyValue($field, $oldData[$field] ?? null) }}</td>@endif<td>{{ $historyValue($field, $newData[$field]) }}</td></tr>@endforeach</tbody>
                </table></div>
                @endif
                @if($geometryChanged)<p class="va-history-geometry">{{ array_key_exists('geometry', $oldData) ? __('Boundary coordinates updated.') : __('Boundary geometry recorded.') }}</p>@endif
                @if(!$newStatus && !is_numeric($newVersion) && !$fieldChanges && !$geometryChanged && !is_string($historyNote) && !array_intersect(array_keys($historyMetrics), array_keys($historyDetails)))<p class="va-help">{{ __('Activity recorded.') }}</p>@endif
            </div>
        </details>
    @empty
        <p class="va-help">{{ __('No history available.') }}</p>
    @endforelse
</section>
