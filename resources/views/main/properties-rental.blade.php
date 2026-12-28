@extends('layouts.main')
@section('title') {{ __('Properties For Rent') }} @endsection
@section('style')
<style type="text/css">
    @include('main.partials.property-rental-hero-styles')
    @include('main.partials.property-rental-market-styles')
</style>
@endsection
@section('content')
@include('main.partials.property-rental-hero')
@include('main.partials.property-rental-summary')
@include('main.partials.property-rental-results-sidebar')
@include('main.partials.property-rental-footer-promo')
@endsection
@section('script')
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function () {
        const sortSelect = document.getElementById('property-rental-sort-filter');
        const hiddenSort = document.getElementById('property-rental-sort');
        const filterForm = document.getElementById('property-rental-filter-form');

        if (sortSelect && hiddenSort && filterForm) {
            sortSelect.addEventListener('change', function () {
                hiddenSort.value = this.value;
                filterForm.submit();
            });
        }
    });
</script>
@endsection
