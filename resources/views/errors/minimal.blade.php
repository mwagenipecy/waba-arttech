@extends('errors.layout')

@section('title', 'Something went wrong — Waba')
@section('code', $exception->getStatusCode())
@section('heading', 'Something went wrong')
@section('message', 'We could not complete your request. Please try again or return to the home page.')
