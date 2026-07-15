{{-- ============================================================
     Pricing Card Component
     Props:
       name:        string — plan name
       price:       string — price value (e.g. "99" or "Custom")
       period:      string — billing period (e.g. "/month")
       description: string — short plan description
       features:    array  — list of feature strings
       highlighted: bool   — shows "Most Popular" badge
       cta-label:   string — button text
       cta-href:    string — button URL
     ============================================================ --}}
@props([
    'name'        => 'Starter',
    'price'       => '0',
    'period'      => '/month',
    'description' => '',
    'features'    => [],
    'highlighted' => false,
    'ctaLabel'    => 'Get Started',
    'ctaHref'     => '/contact-us',
])

<div class="relative flex flex-col rounded-3xl transition-all duration-300 hover:-translate-y-1
    {{ $highlighted
        ? 'bg-hero-gradient border-2 border-brand-blue shadow-[0_0_40px_rgba(46,46,128,0.25)] text-white scale-[1.02]'
        : 'bg-white border border-gray-200 shadow-[0_4px_24px_rgba(0,0,0,0.06)] hover:shadow-[0_16px_48px_rgba(0,0,0,0.12)] hover:border-brand-blue/20 text-gray-900'
    }}"
>

    {{-- Most Popular Badge --}}
    @if($highlighted)
        <div class="absolute -top-4 left-1/2 -translate-x-1/2">
            <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-brand-green text-white text-xs font-semibold shadow-lg">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
                Most Popular
            </span>
        </div>
    @endif

    <div class="p-8 flex-1 flex flex-col">

        {{-- Plan Header --}}
        <div class="mb-6">
            <h3 class="text-xl font-bold {{ $highlighted ? 'text-white' : 'text-gray-900' }}">
                {{ $name }}
            </h3>
            <p class="mt-1 text-sm {{ $highlighted ? 'text-indigo-200' : 'text-gray-500' }}">
                {{ $description }}
            </p>
        </div>

        {{-- Price --}}
        <div class="mb-8">
            <div class="flex items-baseline gap-1">
                @if(is_numeric($price))
                    <span class="text-sm font-medium {{ $highlighted ? 'text-indigo-200' : 'text-gray-500' }}">$</span>
                    <span class="text-5xl font-extrabold tracking-tight {{ $highlighted ? 'text-white' : 'text-gray-900' }}">{{ $price }}</span>
                @else
                    <span class="text-4xl font-extrabold tracking-tight {{ $highlighted ? 'text-white' : 'text-gray-900' }}">{{ $price }}</span>
                @endif
                @if($period)
                    <span class="text-sm {{ $highlighted ? 'text-indigo-200' : 'text-gray-500' }}">{{ $period }}</span>
                @endif
            </div>
        </div>

        {{-- CTA Button --}}
        <x-ui.button
            href="{{ $ctaHref }}"
            variant="{{ $highlighted ? 'secondary' : 'outline' }}"
            size="md"
            class="w-full justify-center mb-8"
        >
            {{ $ctaLabel }}
        </x-ui.button>

        {{-- Feature List --}}
        @if(count($features) > 0)
            <ul class="space-y-3 flex-1" role="list">
                @foreach($features as $feature)
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 mt-0.5 {{ $highlighted ? 'text-brand-green-light' : 'text-brand-green' }}"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="text-sm {{ $highlighted ? 'text-indigo-100' : 'text-gray-600' }}">{{ $feature }}</span>
                    </li>
                @endforeach
            </ul>
        @endif

    </div>
</div>
