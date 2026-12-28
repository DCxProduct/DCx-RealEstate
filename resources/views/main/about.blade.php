@extends('layouts.main')
@section('title', __('contents.about'))
@section('content')
@include(app()->getLocale() === 'km' ? 'main.static.about-km' : 'main.static.about-en')
@endsection
