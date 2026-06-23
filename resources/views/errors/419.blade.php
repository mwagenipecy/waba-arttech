@extends('errors.layout')

@section('title', 'Session expired — Waba')
@section('code', '419')
@section('heading', 'Session expired')
@section('message', 'Your session has expired. Please go back and try again.')

@section('secondary')
    <a href="javascript:history.back()" class="text-sm font-medium text-waba-teal hover:text-waba-orange transition">
        Go back
    </a>
@endsection
