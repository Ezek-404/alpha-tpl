@extends('errors.layout')

@section('code', '403')
@section('slug', 'FORBIDDEN')
@section('title', 'Access Denied')
@section('message', 'Wala kang sapat na pahintulot upang buksan, i-edit, o i-cancel ang record na ito.')

@section('actions')
    <button type="button" onclick="window.history.back()" class="err-btn">Go Back</button>
@endsection