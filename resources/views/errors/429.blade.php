@extends('layouts.app')

@php
    $errorSeoOverrides = [
        'title' => 'Too Many Requests | LedgerGenie',
        'description' => "Oops! You've made too many requests. Please wait a moment, then return to LedgerGenie or contact support.",
        'robots' => 'noindex, nofollow',
    ];
@endphp

@section('title', 'Too Many Requests | LedgerGenie')
@section('description', "Oops! You've made too many requests. Please wait a moment, then return to LedgerGenie or contact support.")

@section('content')
    <x-errors.page
        code="429"
        heading="Too Many Requests"
        icon="too-many"
        message="Oops! You've made too many requests in a short time. Wait a moment and try again so LedgerGenie stays fast for everyone."
    />
@endsection
