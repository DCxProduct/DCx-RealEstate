@extends('layouts.main')
@section('title', __('site_pages.privacy.title'))
@section('style')<link rel="stylesheet" href="{{ asset('main/css/site-pages.css') }}?v={{ filemtime(public_path('main/css/site-pages.css')) }}">@endsection
@section('content')
@include('main.static.information-page', ['page' => __('site_pages.privacy')])
@endsection
