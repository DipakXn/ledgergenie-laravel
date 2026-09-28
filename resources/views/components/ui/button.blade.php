{{-- ============================================================
     Button Component
     Props:
       variant: primary | secondary | ghost | outline | white | danger
       size:    sm | md | lg
       href:    string (renders <a> if provided, else <button>)
       type:    button | submit | reset
     ============================================================ --}}
@props([
    'variant' => 'primary',
    'size'    => 'md',
    'href'    => null,
    'type'    => 'button',
])

@php
$sizeClasses = [
    'sm' => 'px-4 py-2 text-sm gap-1.5',
    'md' => 'px-5 py-2.5 text-sm gap-2',
    'lg' => 'px-7 py-3.5 text-base gap-2',
];

$variantClasses = [
    'primary'   => 'bg-brand-blue text-white hover:bg-brand-blue-dark active:scale-[0.98] shadow-md hover:shadow-lg hover:shadow-brand-blue/25',
    'secondary' => 'bg-brand-green text-white hover:bg-brand-green-dark active:scale-[0.98] shadow-md hover:shadow-lg hover:shadow-brand-green/25',
    'ghost'         => 'bg-transparent text-brand-blue hover:bg-brand-blue/5 border-transparent',
    'outline'       => 'bg-transparent text-brand-blue border-brand-blue hover:bg-brand-blue hover:text-white',
    'outline-white' => 'bg-transparent text-white border-white hover:bg-white/10 hover:text-white',
    'white'         => 'bg-white text-brand-blue hover:bg-slate-100 hover:text-brand-blue-dark active:scale-[0.98] shadow-md hover:shadow-lg',
    'danger'        => 'bg-red-600 text-white hover:bg-red-700 active:scale-[0.98] shadow-md',
];

$baseClasses = 'btn font-semibold rounded-[0.625rem] transition-[color,background-color,border-color,box-shadow,transform,opacity] duration-200 cursor-pointer inline-flex items-center whitespace-nowrap border-2 border-transparent';

$classes = $baseClasses
    . ' ' . ($sizeClasses[$size] ?? $sizeClasses['md'])
    . ' ' . ($variantClasses[$variant] ?? $variantClasses['primary']);

// Ensure outline border is visible
if (in_array($variant, ['outline', 'outline-white'])) {
    $classes = str_replace('border-transparent', '', $classes);
}
@endphp

@if($href)
    <a
        href="{{ $href }}"
        {{ $attributes->merge(['class' => $classes]) }}
    >{{ $slot }}</a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->merge(['class' => $classes]) }}
    >{{ $slot }}</button>
@endif
