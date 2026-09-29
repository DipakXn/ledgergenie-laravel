@extends('layouts.app')

@php
    $errorSeoOverrides = [
        'title' => 'Service Unavailable | LedgerGenie',
        'description' => 'Oops! LedgerGenie is temporarily unavailable. Please check back shortly or contact our support team.',
        'robots' => 'noindex, nofollow',
    ];
@endphp

@section('title', 'Service Unavailable | LedgerGenie')
@section('description', 'Oops! LedgerGenie is temporarily unavailable. Please check back shortly or contact our support team.')

@section('content')
    <x-errors.page
        code="503"
        heading="Service Unavailable"
        icon="unavailable"
        message="Oops! LedgerGenie is temporarily unavailable while we make a few improvements. Please check back shortly and we'll be ready to automate your bookkeeping again."
    />
@endsection
