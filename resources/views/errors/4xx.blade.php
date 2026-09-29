@extends('layouts.app')

@php
    $status = (int) $exception->getStatusCode();
    $heading = \Symfony\Component\HttpFoundation\Response::$statusTexts[$status] ?? 'Request Error';
    $description = 'Oops! We could not complete that request. Return to LedgerGenie homepage or contact our support team.';
    $errorSeoOverrides = [
        'title' => $heading.' | LedgerGenie',
        'description' => $description,
        'robots' => 'noindex, nofollow',
    ];
@endphp

@section('title', $heading.' | LedgerGenie')
@section('description', $description)

@section('content')
    <x-errors.page
        :code="$status"
        :heading="$heading"
        icon="bad-request"
        message="Oops! We couldn't complete that request. Go back and try again, or return home to keep automating your bookkeeping."
    />
@endsection
