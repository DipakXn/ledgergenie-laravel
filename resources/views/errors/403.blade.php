@extends('layouts.app')

@php
    $errorSeoOverrides = [
        'title' => 'Forbidden | LedgerGenie',
        'description' => "Oops! You don't have permission to view this page. Return to LedgerGenie homepage or contact our support team.",
        'robots' => 'noindex, nofollow',
    ];
@endphp

@section('title', 'Forbidden | LedgerGenie')
@section('description', "Oops! You don't have permission to view this page. Return to LedgerGenie homepage or contact our support team.")

@section('content')
    <x-errors.page
        code="403"
        heading="Forbidden"
        icon="forbidden"
        message="Oops! You don't have permission to view this page. If this seems wrong, contact our support team and we'll help you sort it out."
    />
@endsection
