@extends('layouts.app')

@php
    $errorSeoOverrides = [
        'title' => 'Server Error | LedgerGenie',
        'description' => 'Oops! Something went wrong on our side. Return to LedgerGenie homepage or contact our support team.',
        'robots' => 'noindex, nofollow',
    ];
@endphp

@section('title', 'Server Error | LedgerGenie')
@section('description', 'Oops! Something went wrong on our side. Return to LedgerGenie homepage or contact our support team.')

@section('content')
    <x-errors.page
        code="500"
        heading="Server Error"
        icon="server"
        message="Oops! Something went wrong on our side while handling your request. Please try again in a moment, or contact support if it keeps happening."
    />
@endsection
