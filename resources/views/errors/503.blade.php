@extends('errors.layout')

@section('code', '503')
@section('slug', 'MAINTENANCE_MODE')
@section('pill_class', 'err-pill--info')
@section('title', 'Service Unavailable')
@section('message', 'Naka-maintenance pansamantala ang system upang mag-update. Pakisubukan ulit pagkalipas ng ilang minuto.')

@section('actions')
    <button type="button" onclick="window.location.reload()" class="err-btn">Check Again</button>
@endsection