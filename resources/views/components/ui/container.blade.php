{{-- ============================================================
     Container Component
     Props:
       size: sm | md | lg | xl | 2xl | full
     ============================================================ --}}
@props([
    'size' => 'xl',
])

@php
$maxWidth = [
    'sm'   => 'max-w-2xl',
    'md'   => 'max-w-3xl',
    'lg'   => 'max-w-5xl',
    'xl'   => 'max-w-7xl',
    '2xl'  => 'max-w-screen-2xl',
    'full' => 'max-w-full',
];

$classes = ($maxWidth[$size] ?? $maxWidth['xl']) . ' mx-auto px-4 sm:px-6 lg:px-8';
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
