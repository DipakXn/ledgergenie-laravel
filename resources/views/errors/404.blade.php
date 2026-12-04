@extends('layouts.app')

@php
    $errorSeoOverrides = [
        'title' => 'Page Not Found | LedgerGenie',
        'description' => 'Oops! The page you requested could not be found. Return to LedgerGenie homepage or contact our support team.',
        'robots' => 'noindex, follow',
    ];
@endphp

@section('title', 'Page Not Found | LedgerGenie')
@section('description', 'Oops! The page you requested could not be found. Return to LedgerGenie homepage or contact our support team.')

@section('content')
    <x-errors.page
        code="404"
        heading="Page Not Found"
        message="Oops! The page you are looking for doesn't exist, has been removed, or was typed incorrectly. Let's get you back to automating your bookkeeping!"
    />
@endsection
