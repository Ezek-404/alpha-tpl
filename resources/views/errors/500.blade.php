@extends('errors.layout')

@section('code', '500')
@section('slug', 'SERVER_ERROR')
@section('title', 'Server Error')
@section('message', 'May hindi inaasahang problema sa server habang pinoproseso ang iyong request. Subukan ulit mamaya.')

@section('actions')
    <button type="button" onclick="window.location.reload()" class="err-btn">Try Again</button>
@endsection