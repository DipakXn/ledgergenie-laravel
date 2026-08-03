{{-- ============================================================
     Section Heading Component
     Props:
       eyebrow:     string — small label above title (optional)
       title:       string — main heading text
       description: string — body text below title (optional)
       align:       left | center
       gradient:    bool — apply gradient to title text
     ============================================================ --}}
@props([
    'eyebrow'     => null,
    'title'       => '',
    'description' => null,
    'align'       => 'center',
    'gradient'    => false,
])

@php
$alignClass = $align === 'left'
    ? 'text-left'
    : 'text-center mx-auto';

$titleClass = $gradient ? 'text-gradient-blue' : 'text-gray-900';
@endphp

<div {{ $attributes->merge(['class' => ($align === 'center' ? 'text-center' : 'text-left')]) }}>

    @if($eyebrow)
        <div class="inline-flex items-center gap-2 mb-4 {{ $align === 'center' ? 'justify-center' : '' }}">
            <x-ui.badge color="blue">{{ $eyebrow }}</x-ui.badge>
        </div>
    @endif

    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight {{ $titleClass }} {{ $alignClass }}">
        {{ $title }}
    </h2>

    @if($description)
        <p class="mt-4 text-lg text-muted leading-relaxed max-w-2xl {{ $align === 'center' ? 'mx-auto' : '' }}">
            {{ $description }}
        </p>
    @endif

    {{ $slot }}

</div>
