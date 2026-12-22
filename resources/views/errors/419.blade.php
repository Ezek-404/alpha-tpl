@extends('errors.layout')

@section('code', '419')
@section('slug', 'SESSION_EXPIRED')
@section('pill_class', 'err-pill--warn')
@section('title', 'Page Expired')
@section('message', 'Nag-expire na ang iyong session o security token. I-reload ang page at subukang muli ang form o modal.')

@section('actions')
    <button type="button" onclick="window.location.reload()" class="err-btn">Reload Page</button>
@endsection