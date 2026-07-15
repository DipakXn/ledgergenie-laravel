{{-- ============================================================
     Card Component
     Props:
       hover:   bool  — enables lift-on-hover effect
       padding: sm | md | lg
     ============================================================ --}}
@props([
    'hover'   => true,
    'padding' => 'md',
])

@php
$paddingClasses = [
    'sm' => 'p-4',
    'md' => 'p-6',
    'lg' => 'p-8',
];

$baseClasses = 'bg-white rounded-2xl border border-gray-100 shadow-[0_4px_24px_rgba(0,0,0,0.06)] transition-all duration-300';

$hoverClasses = $hover
    ? ' hover:-translate-y-1 hover:shadow-[0_16px_48px_rgba(0,0,0,0.12)] hover:border-brand-blue/20'
    : '';

$classes = $baseClasses . $hoverClasses . ' ' . ($paddingClasses[$padding] ?? $paddingClasses['md']);
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
