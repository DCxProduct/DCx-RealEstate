@extends('layouts.main')
@php
    $pageRentalType = !empty($type) ? \App\Models\Rental_Type::find($type) : null;
    $pageRentalTitle = $pageRentalType?->{'title_'.app()->getLocale()} ?? $pageRentalType?->title_en ?? __('contents.newOtherRental');
@endphp
@section('title') {{ $pageRentalTitle }} @endsection
@section('style')
<style type="text/css">
    @include('main.partials.other-rental-hero-styles')
    @include('main.partials.other-rental-listing-styles')
</style>
@endsection
@section('content')
@include('main.partials.other-rental-hero')
@include('main.partials.other-rental-summary')
@include('main.partials.other-rental-results-grid', ['showMap' => false])
@endsection
@section('script')
<script type="text/javascript">
    $('#sort-filter').change(function(){
        $('#sort').val($('#sort-filter').val());
        $('#search-form').submit();
    });
</script>
@endsection
