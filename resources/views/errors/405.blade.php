@extends('errors.layout')

@section('code', '405')
@section('slug', 'METHOD_NOT_ALLOWED')
@section('pill_class', 'err-pill--warn')
@section('title', 'Method Not Allowed')
@section('message', 'Hindi pinapayagan ang HTTP method na ginamit para sa endpoint na ito.')

@section('actions')
    <button type="button" onclick="window.history.back()" class="err-btn">Go Back</button>
@endsection