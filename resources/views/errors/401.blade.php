@extends('errors.layout')

@section('code', '401')
@section('slug', 'UNAUTHORIZED')
@section('pill_class', 'err-pill--warn')
@section('title', 'Unauthorized')
@section('message', 'Kailangan mong mag-login muna upang ma-access ang page o action na ito.')

@section('actions')
    @if (Route::has('login'))
        <a href="{{ route('login') }}" class="err-btn">Login</a>
    @endif
@endsection