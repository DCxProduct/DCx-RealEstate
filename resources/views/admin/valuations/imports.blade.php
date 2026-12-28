@extends('layouts.admin')
@section('title',__('Valuation Imports'))
@section('content')
<div class="valuation-admin">
@include('admin.valuations.shared')


<div class="bg-white card-box dcx-list-panel border-20 va-panel">
<div class="dcx-list-heading adm-page-toolbar"><div><span class="adm-eyebrow">{{ __('DATA MANAGEMENT') }}</span><h1>{{ __('Valuation imports') }}</h1><p class="va-note">{{ __('Upload → validate preview → import drafts → submit → review → publish. Imports never publish automatically.') }}</p></div>@adminRoute('admin.valuation-imports.create')<a class="btn-two adm-create-button" href="{{ route('admin.valuation-imports.create') }}">{{ __('+ Import data') }}</a>@endadminRoute</div>
<div class="table-responsive"><table class="va-table"><thead><tr><th>{{ __('Batch') }}</th><th>{{ __('Source / File') }}</th><th>{{ __('Kind') }}</th><th>{{ __('Counts') }}</th><th>{{ __('Status') }}</th><th>{{ __('Action') }}</th></tr></thead><tbody>
@forelse($imports as $batch)<tr><td>#{{ $batch->id }}</td><td>{{ $batch->source_name }}<br><small>{{ $batch->filename }}</small></td><td>{{ __(ucfirst($batch->kind)) }}</td><td>{{ number_format($batch->summary['received']) }} {{ __('received') }}<br>{{ number_format($batch->summary['inserted'] ?? $batch->summary[__('accepted')]) }} {{ isset($batch->summary['inserted']) ? __('imported') : __('accepted') }}</td><td>{{ __(ucfirst($batch->status)) }}</td><td><a href="{{ route('admin.valuation-imports.show',$batch->id) }}">{{ __('View batch') }}</a></td></tr>@empty<tr><td colspan="6">{{ __('No imports yet.') }}</td></tr>@endforelse
</tbody></table></div><div class="mt-4 dcx-list-footer">{{ $imports->links('pagination::bootstrap-5') }}</div></div></div>
@endsection
