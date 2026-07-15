{{-- ============================================================
     Badge Component
     Props:
       color: blue | green | purple | amber | gray | red
       size:  sm | md
     ============================================================ --}}
@props([
    'color' => 'blue',
    'size'  => 'md',
])

@php
$colorClasses = [
    'blue'   => 'bg-brand-blue/10 text-brand-blue ring-brand-blue/20',
    'green'  => 'bg-brand-green/10 text-brand-green ring-brand-green/20',
    'purple' => 'bg-purple-50 text-purple-700 ring-purple-700/20',
    'amber'  => 'bg-amber-50 text-amber-700 ring-amber-700/20',
    'gray'   => 'bg-gray-100 text-gray-600 ring-gray-500/20',
    'red'    => 'bg-red-50 text-red-700 ring-red-700/20',
];

$sizeClasses = [
    'sm' => 'px-2 py-0.5 text-xs',
    'md' => 'px-2.5 py-1 text-xs',
];

$baseClasses = 'inline-flex items-center gap-1 rounded-full font-medium ring-1 ring-inset';

$classes = $baseClasses
    . ' ' . ($colorClasses[$color] ?? $colorClasses['blue'])
    . ' ' . ($sizeClasses[$size] ?? $sizeClasses['md']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
