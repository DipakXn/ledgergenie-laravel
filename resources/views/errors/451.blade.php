@extends('layouts.app')

@php
    $errorSeoOverrides = [
        'title' => 'Unavailable For Legal Reasons | LedgerGenie',
        'description' => 'This page is unavailable for legal reasons.',
        'robots' => 'noindex, follow',
    ];
@endphp

@section('title', 'Unavailable For Legal Reasons | LedgerGenie')
@section('description', 'This page is unavailable for legal reasons.')

@section('content')
    <x-errors.page
        code="451"
        heading="Unavailable For Legal Reasons"
        message="This page is unavailable for legal reasons. Head home to keep automating your bookkeeping."
    />
@endsection
