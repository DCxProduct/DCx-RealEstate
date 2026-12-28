@extends('layouts.admin')
@section('title',__('Import Valuation Data'))
@section('content')
<section class="dcx-form-panel">
<div class="dcx-form-heading"><div class="dcx-form-heading-copy"><div class="adm-create-intro"><span class="adm-eyebrow">{{ __('NEW IMPORT') }}</span><h1>{{ __('Import valuation data') }}</h1><p>{{ __('Preview and validate a file before creating draft records.') }}</p></div></div><a class="adm-back-link" href="{{ route('admin.valuation-imports.index') }}">{{ __('← Back to imports') }}</a></div>
<div class="dcx-form-content">
<div class="valuation-admin adm-create-page">
@include('admin.valuations.shared')


<div class="bg-white card-box border-20 va-panel dcx-form-section">
<p class="va-note">{{ __('Valuations: UTF-8 CSV, a JSON records array, or the existing types/rows JSON dataset. Boundaries: KML or GeoJSON FeatureCollection. Maximum 20 MB and 50,000 items per file, subject to the server upload limit.') }}</p>
@adminRoute('admin.valuation-imports.template')<a href="{{ route('admin.valuation-imports.template') }}" class="btn btn-outline-secondary mb-4">{{ __('Download valuation CSV template') }}</a>@endadminRoute
<form method="post" enctype="multipart/form-data" action="{{ route('admin.valuation-imports.stage') }}">@csrf
<div class="va-grid">
<div class="va-field"><label for="import-kind">{{ __('Data *') }}</label><select class="form-control" id="import-kind" name="kind"><option value="records" @selected(old('kind')==='records')>{{ __('Valuation records') }}</option><option value="boundaries" @selected(old('kind')==='boundaries')>{{ __('Reference boundaries') }}</option></select></div>
<div class="va-field"><label for="source-name">{{ __('Source name *') }}</label><input class="form-control" id="source-name" name="source_name" value="{{ old('source_name') }}" required maxlength="255" placeholder="{{ __('Approved source and reporting period') }}"></div>
<div class="va-field va-full"><label for="import-file">{{ __('File *') }}</label><input class="form-control" id="import-file" type="file" name="file" accept=".csv,.json,.geojson,.kml" required></div>
<div class="va-full"><label><input type="checkbox" name="keep_duplicates" value="1" @checked(old('keep_duplicates'))> {{ __('Keep exact duplicate entries (only when intentionally preserving source rows)') }}</label><small class="va-help">{{ __('By default, exact matches already imported or repeated in this file are skipped. Matching case numbers alone never overwrite an existing record. Correct an existing record through Edit.') }}</small></div>
</div><button class="btn-two mt-4">{{ __('Validate & preview') }}</button></form>
</div></div>

</div>
</section>
@endsection
