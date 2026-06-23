@extends('errors.layout')

@section('title', 'Page not found — Waba')
@section('code', '404')
@section('heading', 'Page not found')
@section('message', 'The page you are looking for does not exist or may have been moved.')

@section('secondary')
    <a href="{{ route('registration') }}" class="text-sm font-medium text-waba-teal hover:text-waba-orange transition">
        Register for exhibition
    </a>
@endsection
