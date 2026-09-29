@extends('layouts.app')

@php
    $errorSeoOverrides = [
        'title' => 'Method Not Allowed | LedgerGenie',
        'description' => "Oops! This page doesn't accept that request. Return to LedgerGenie homepage or contact our support team.",
        'robots' => 'noindex, nofollow',
    ];
@endphp

@section('title', 'Method Not Allowed | LedgerGenie')
@section('description', "Oops! This page doesn't accept that request. Return to LedgerGenie homepage or contact our support team.")

@section('content')
    <x-errors.page
        code="405"
        heading="Method Not Allowed"
        icon="method-not-allowed"
        message="Oops! This page doesn't accept the kind of request that was sent. Let's get you back to automating your bookkeeping."
    />
@endsection
