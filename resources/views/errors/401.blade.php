@extends('layouts.app')

@php
    $errorSeoOverrides = [
        'title' => 'Unauthorized | LedgerGenie',
        'description' => 'Oops! You need to sign in to view this page. Return to LedgerGenie homepage or contact our support team.',
        'robots' => 'noindex, nofollow',
    ];
@endphp

@section('title', 'Unauthorized | LedgerGenie')
@section('description', 'Oops! You need to sign in to view this page. Return to LedgerGenie homepage or contact our support team.')

@section('content')
    <x-errors.page
        code="401"
        heading="Unauthorized"
        icon="unauthorized"
        message="Oops! You need to be signed in before you can view this page. Head back home to sign in, or contact support if you think this is a mistake."
    />
@endsection
