@extends('layouts.app')

@php
    $status = (int) $exception->getStatusCode();
    $heading = \Symfony\Component\HttpFoundation\Response::$statusTexts[$status] ?? 'Server Error';
    $description = 'Oops! Something went wrong on our side. Return to LedgerGenie homepage or contact our support team.';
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
        icon="server"
        message="Oops! Something went wrong on our side. Please try again in a moment, or contact support if the problem continues."
    />
@endsection
