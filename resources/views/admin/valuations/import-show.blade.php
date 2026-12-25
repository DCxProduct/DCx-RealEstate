@extends('layouts.admin')
@section('title',__('Valuation Import #').$import->id)
@section('content')
<div class="valuation-admin">
@include('admin.valuations.shared')
<div class="adm-page-toolbar"><div><span class="adm-eyebrow">{{ strtoupper($import->status) }}</span><h1>{{ __('Import #') }}{{ $import->id }}</h1></div></div>
<div class="bg-white card-box border-20 va-panel"><h2>{{ $import->source_name }}</h2><p>{{ $import->filename }} · {{ $import->kind }}</p>
<p>{{ number_format($import->summary['received']) }} {{ __('received ·') }} {{ number_format($import->summary[__('accepted')]) }} {{ __('accepted ·') }} {{ number_format($import->summary['duplicates']) }} {{ __('exact duplicate entries') }} {{ $import->summary['kept_duplicates'] ? '(kept)' : '(skipped)' }}</p>
@if($import->status==='staged')
<p class="va-note">{{ __('These rows have only been staged. Import creates drafts; review and publication are still required.') }}</p>
<details open><summary>{{ __('Preview first 5 accepted items') }}</summary><pre>{{ json_encode(array_slice($import->staged_data ?? [],0,5),JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre></details>
@adminRoute('admin.valuation-imports.commit')<form method="post" action="{{ route('admin.valuation-imports.commit',$import->id) }}">@csrf<button class="btn-two mt-4">{{ __('Import') }} {{ number_format($import->summary[__('accepted')]) }} {{ __('accepted items as drafts') }}</button></form>@endadminRoute
@else
<p class="va-alert">{{ number_format($import->summary['inserted'] ?? 0) }} {{ __('items imported. Exact files cannot be imported twice.') }}</p>
@php $model=app(\App\Services\ValuationData::class)->model($import->kind); $statuses=$model::where('import_id',$import->id)->selectRaw('status, COUNT(*) AS total')->groupBy('status')->pluck('total','status'); @endphp
<p>@foreach($statuses as $status=>$count)<span class="va-status">{{ __(ucwords(str_replace('_',' ',$status))) }}: {{ number_format($count) }}</span> @endforeach</p>
<div class="va-actions mt-4">
@adminRoute('admin.valuation-imports.submit')<form method="post" action="{{ route('admin.valuation-imports.submit',$import->id) }}">@csrf<button class="btn btn-primary">{{ __('Submit eligible drafts for review') }}</button></form>@endadminRoute
@adminRoute('admin.valuation-review.index')<a class="btn btn-outline-secondary" href="{{ route('admin.valuation-review.index',['kind'=>$import->kind,'import_id'=>$import->id]) }}">{{ __('Review this batch') }}</a>@endadminRoute
@adminRoute('admin.valuation-publication.index')<a class="btn btn-outline-secondary" href="{{ route('admin.valuation-publication.index',['kind'=>$import->kind,'import_id'=>$import->id]) }}">{{ __('Publish approved items') }}</a>@endadminRoute
</div>
@endif
<details class="mt-4"><summary>{{ __('Import provenance') }}</summary><p>SHA-256: {{ $import->fingerprint }}<br>{{ __('Created') }} {{ $import->created_at }} {{ __('· Admin') }} {{ $import->created_by ?? 'system' }}</p><pre>{{ json_encode($import->metadata,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre></details>
</div></div>
@endsection
