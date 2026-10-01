@extends('layouts.app')

@php
    $errorSeoOverrides = [
        'title' => 'Page Expired | LedgerGenie',
        'description' => 'Oops! Your session has expired. Return to LedgerGenie homepage or contact our support team.',
        'robots' => 'noindex, nofollow',
    ];
@endphp

@section('title', 'Page Expired | LedgerGenie')
@section('description', 'Oops! Your session has expired. Return to LedgerGenie homepage or contact our support team.')

@section('content')
    <x-errors.page
        code="419"
        heading="Page Expired"
        icon="expired"
        message="Oops! Your session expired for security reasons, so this page needs to be refreshed. Go back and try again, and we'll pick up where you left off."
    />
@endsection
