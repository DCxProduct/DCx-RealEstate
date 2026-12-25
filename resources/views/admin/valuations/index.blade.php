@extends('layouts.admin')
@section('title', request('status') === 'archived' ? ($kind === 'records' ? __('Deleted Valuations') : __('Deleted Boundaries')) : ($kind === 'records' ? __('Valuation Records') : __('Reference Boundaries')))
@section('style')
@if($kind === 'records')<link rel="stylesheet" href="{{ asset('main/css/valuation-records.css') }}?v={{ filemtime(public_path('main/css/valuation-records.css')) }}">@endif
@endsection
@section('content')
<div class="valuation-admin {{ $kind === 'records' ? 'va-records-page' : '' }}">
@php $showTrash = request('status') === 'archived'; @endphp
@include('admin.valuations.shared')


<div class="bg-white card-box dcx-list-panel border-20 va-panel">
<div class="dcx-list-heading adm-page-toolbar"><div><span class="adm-eyebrow">{{ $showTrash ? __('TRASH') : __('LAND INTELLIGENCE') }}</span><h1>{{ $showTrash ? ($kind === 'records' ? __('Deleted valuations') : __('Deleted boundaries')) : ($kind === 'records' ? __('Valuation records') : __('Reference boundaries')) }}</h1><p class="va-note">{{ $showTrash ? __('Deleted items are hidden from the public map and kept in the database. Restore returns them as private drafts; review and publish again when ready.') : __('Submit, approve and publish directly from the table. Draft changes stay private; an existing public version remains visible until the next publication.') }}</p></div>
@adminRoute($routePrefix.'create')<a class="btn-two adm-create-button" href="{{ route($routePrefix.'create') }}">{{ __('+ Create') }} {{ $kind === 'records' ? __('valuation') : __('boundary') }}</a>@endadminRoute</div>

<form class="va-filters" method="get" data-auto-filter>
<div class="va-search-field"><label for="va-search">{{ __('Search') }}</label><div class="va-search-control">@if($kind === 'records')<i class="fa-regular fa-magnifying-glass" aria-hidden="true"></i>@endif<input id="va-search" class="form-control" name="q" value="{{ request('q') }}" placeholder="{{ __('Case, address, type or source') }}" maxlength="200"></div></div>
<div><label for="va-status">{{ __('Status') }}</label><select class="form-control" name="status" id="va-status"><option value="">{{ __('All active records') }}</option>@foreach(['draft','pending_review','reviewed','published','archived'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ $status === 'archived' ? __('Deleted (Trash)') : __(ucwords(str_replace('_',' ',$status))) }}</option>@endforeach</select></div>
<div><label for="va-import">{{ __('Import batch') }}</label><input class="form-control" id="va-import" name="import_id" type="number" min="1" value="{{ request('import_id') }}"></div>
<noscript><button class="btn btn-primary" type="submit">{{ __('Filter') }}</button></noscript><a href="{{ route($routePrefix.'index', $showTrash ? ['status'=>'archived'] : []) }}" class="btn btn-outline-secondary">{{ __('Reset') }}</a>
<a href="{{ route($routePrefix.'index', $showTrash ? request()->except(['page','status']) : array_merge(request()->except(['page','status']), ['status'=>'archived'])) }}" class="btn btn-outline-secondary va-trash-link"><i class="bi {{ $showTrash ? 'bi-arrow-left' : 'bi-trash' }}" aria-hidden="true"></i>{{ $showTrash ? __('Back to active records') : __('Trash') }}</a>
</form>
<p class="va-results-count"><strong>{{ number_format($items->total()) }}</strong> {{ $showTrash ? __('deleted items') : __('matching items') }}</p>
<div class="table-responsive"><table class="va-table"><thead><tr><th>{{ __('ID / Case') }}</th><th @if($kind === 'records') data-table-primary @endif>{{ $kind === 'records' ? __('Location / Type') : __('Boundary / Source') }}</th><th>{{ $kind === 'records' ? __('USD / m²') : __('Geometry') }}</th><th>{{ __('Status') }}</th><th>{{ __('Actions') }}</th></tr></thead><tbody>
@forelse($items as $item)
<tr><td><span class="va-record-id">#{{ $item->id }}</span>@if($item->data['case_number'] ?? '')<br><span class="va-record-case">{{ $item->data['case_number'] }}</span>@endif @if(data_get($item->data,'_submission.type')==='user')<br><small>{{ __('Submitted by user #') }}{{ data_get($item->data,'_submission.user_id') }}</small>@endif</td><td><span class="va-record-location">{{ $item->data['address'] ?? $item->data['name'] ?? '' }}</span><br><small>{{ $item->data['property_type'] ?? $item->data['source'] }}</small></td><td class="va-record-rate">{{ $kind === 'records' ? number_format($item->data['rate_usd_sqm'],2) : $item->data['geometry']['type'] }}</td><td><span class="va-status" data-status="{{ $item->trashed() ? 'archived' : $item->status }}">{{ $item->trashed() ? __('Deleted') : __(ucwords(str_replace('_',' ',$item->status))) }}</span><br><small>{{ !$item->trashed() && $item->published_data !== null ? ($item->status === 'published' ? __('Visible on map') : __('Previous version on map')) : __('Hidden from map') }}</small></td><td>@include('admin.valuations.actions', ['compactActions' => $kind === 'records'])</td></tr>
@empty<tr><td colspan="5">{{ $showTrash ? __('No deleted items match your filters.') : __('No matching items. Create a record or import an approved dataset.') }}</td></tr>@endforelse
</tbody></table></div>
<div class="mt-4 dcx-list-footer">{{ $items->links('pagination::bootstrap-5') }}</div>
</div></div>
@endsection
