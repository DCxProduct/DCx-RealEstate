@extends('layouts.main')
@section('title') {{ __('contents.recoverPass') }} @endsection
@section('content')
    @include('shared.password-recovery', ['resetMode' => true])
@endsection
