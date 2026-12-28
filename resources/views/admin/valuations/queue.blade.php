@extends('layouts.admin')
@section('title', $queue === 'review' ? __('Valuation Review') : __('Valuation Publication'))
@section('content')
<div class="valuation-admin">
@include('admin.valuations.shared')


<div class="bg-white card-box dcx-list-panel border-20 va-panel">
<div class="dcx-list-heading adm-page-toolbar"><div><span class="adm-eyebrow">{{ $queue === 'review' ? __('QUALITY CONTROL') : __('PUBLICATION') }}</span><h1>{{ $queue === 'review' ? __('Review submitted data') : __('Publish approved data') }}</h1><p class="va-note">{{ $queue === 'review' ? __('Inspect the submitted version before approving it. Records stay private until published.') : __('Only approved versions appear here. Publish replaces the public snapshot and updates the map on its next load.') }}</p></div></div>

<form method="get" class="va-filters" data-auto-filter><div><label for="queue-kind">{{ __('Data') }}</label><select id="queue-kind" class="form-control" name="kind"><option value="records" @selected($kind==='records')>{{ __('Valuations') }}</option><option value="boundaries" @selected($kind==='boundaries')>{{ __('Boundaries') }}</option></select></div><div><label for="queue-import">{{ __('Import batch') }}</label><select class="form-control" id="queue-import" name="import_id"><option value="">{{ __('All batches / manual records') }}</option>@foreach($imports as $batch)<option value="{{ $batch->id }}" @selected((string)request('import_id')===(string)$batch->id)>#{{ $batch->id }} — {{ $batch->filename }}</option>@endforeach</select></div><noscript><button class="btn btn-primary" type="submit">{{ __('Filter') }}</button></noscript></form>
@if(request('import_id') && $imports->contains('id',(int)request('import_id')))
@adminRoute('admin.valuation-'.$queue.'.batch')<form class="va-actions mb-4" method="post" action="{{ route('admin.valuation-'.$queue.'.batch',['id'=>(int)request('import_id')]) }}" onsubmit="return confirm({{ json_encode(__('Process all eligible items in this selected import batch?')) }})">@csrf @if($queue==='review')<input class="form-control" name="note" placeholder="{{ __('Batch review note') }}" aria-label="{{ __('Batch review note') }}" maxlength="4000" style="max-width:400px">@endif<button class="btn btn-success">{{ $queue==='review' ? __('Approve') : __('Publish') }} {{ __('eligible items in batch #') }}{{ (int)request('import_id') }}</button></form>@endadminRoute
@endif
<p>{{ number_format($items->total()) }} {{ __('eligible items') }}</p>
<div class="table-responsive"><table class="va-table"><thead><tr><th>{{ __('ID / Case') }}</th><th>{{ __('Submitted information') }}</th><th>{{ __('Actions') }}</th></tr></thead><tbody>
@forelse($items as $item)<tr><td>#{{ $item->id }}<br>{{ $item->data['case_number'] ?? '' }}@if(data_get($item->data,'_submission.type')==='user')<br><small>{{ __('Submitted by user #') }}{{ data_get($item->data,'_submission.user_id') }}</small>@endif<br>{{ __('Version') }} {{ $item->version }}</td><td>{{ $item->data['address'] ?? $item->data['name'] ?? '' }}<br>{{ $item->data['source'] }}<details><summary>{{ __('Inspect submitted data') }}</summary><pre>{{ json_encode($item->data,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre></details>@if($item->review_note)<small>{{ __('Review note:') }} {{ $item->review_note }}</small>@endif</td><td>@include('admin.valuations.actions')</td></tr>@empty<tr><td colspan="3">{{ __('Nothing is waiting in this queue.') }}</td></tr>@endforelse
</tbody></table></div><div class="mt-4 dcx-list-footer">{{ $items->links('pagination::bootstrap-5') }}</div>
</div></div>
@endsection
