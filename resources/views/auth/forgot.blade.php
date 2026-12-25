@extends('layouts.main')
@section('title') {{ __('Forgot Password') }} @endsection
@section('content')
    @include('shared.password-recovery', ['resetMode' => false])
@endsection
