@extends('layouts.minimal')

@php
    $errorSeoOverrides = [
        'title' => 'Scheduled Maintenance | LedgerGenie',
        'description' => 'LedgerGenie is temporarily offline for scheduled maintenance. We will be back shortly.',
        'robots' => 'noindex, nofollow',
    ];
@endphp

@section('content')
    <x-errors.maintenance />
@endsection