@extends('layouts.app')

@php
    $errorSeoOverrides = [
        'title' => 'Bad Request | LedgerGenie',
        'description' => 'Oops! The request could not be processed. Return to LedgerGenie homepage or contact our support team.',
        'robots' => 'noindex, nofollow',
    ];
@endphp

@section('title', 'Bad Request | LedgerGenie')
@section('description', 'Oops! The request could not be processed. Return to LedgerGenie homepage or contact our support team.')

@section('content')
    <x-errors.page
        code="400"
        heading="Bad Request"
        icon="bad-request"
        message="Oops! That request couldn't be processed because it was incomplete or invalid. Check the link and try again, and we'll get you back to automating your bookkeeping."
    />
@endsection
