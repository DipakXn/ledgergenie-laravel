@extends('layouts.app')

@php
    $errorSeoOverrides = [
        'title' => 'Content Deleted | LedgerGenie',
        'description' => 'This page has been removed and is no longer available.',
        'robots' => 'noindex, follow',
    ];
@endphp

@section('title', 'Content Deleted | LedgerGenie')
@section('description', 'This page has been removed and is no longer available.')

@section('content')
    <x-errors.page
        code="410"
        heading="Content Deleted"
        message="This page has been removed and will not be coming back. Head home to keep automating your bookkeeping."
    />
@endsection
