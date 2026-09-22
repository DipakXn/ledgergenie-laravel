{{-- ============================================================
     Business Plans Section Component
     Renders End Client pricing, setup fee waiver badge,
     limited time offer banner, and 4 pricing cards.
     ============================================================ --}}
@php
    $businessConfig = config('pricing.business_plans');
    $plans = $businessConfig['plans'];
@endphp

<section
    x-show="mainTab === 'business'"
    x-transition:enter="transition ease-out duration-300 transform"
    x-transition:enter-start="opacity-0 translate-y-4"
    x-transition:enter-end="opacity-100 translate-y-0"
    class="py-8 sm:py-10 lg:py-12 bg-gradient-to-b from-white via-surface/60 to-surface/30"
>
    <x-ui.container>

        {{-- Section Eyebrow & Title --}}
        <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-12">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-blue/10 text-brand-blue text-xs sm:text-sm font-semibold mb-3.5 border border-brand-blue/15 shadow-2xs">
                <svg class="w-4 h-4 text-brand-blue" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2H4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span>{{ $businessConfig['badge'] }}</span>
            </div>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight">
                {{ $businessConfig['title'] }}
            </h2>

            {{-- Setup Fee Waiver Notice --}}
            <div class="mt-4.5 inline-flex items-center gap-3 px-4.5 py-2 rounded-2xl bg-white/90 border border-gray-200/90 shadow-sm text-sm sm:text-base text-gray-700 backdrop-blur-sm">
                <span>{{ $businessConfig['setup_fee']['label'] }}</span>
                <span class="line-through text-gray-400 font-semibold">{{ $businessConfig['setup_fee']['original'] }}</span>
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-brand-green/15 text-brand-green-dark font-bold text-xs uppercase tracking-wide border border-brand-green/20">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ $businessConfig['setup_fee']['status'] }}</span>
                </span>
            </div>
        </div>

        {{-- Limited Time Offer Banner --}}
        <div class="max-w-4xl mx-auto mb-14 sm:mb-16 bg-gradient-to-r from-brand-blue/10 via-indigo-50/90 to-brand-green/10 rounded-3xl border border-brand-blue/20 p-6 sm:p-8 text-center relative overflow-hidden shadow-sm hover:border-brand-blue/35 transition-colors duration-300">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-brand-blue text-white text-xs sm:text-sm font-bold mb-3 shadow-md shadow-brand-blue/20">
                <span>{{ $businessConfig['limited_offer']['badge'] }}</span>
            </div>
            <p class="text-base sm:text-lg md:text-xl font-bold text-gray-900 leading-snug">
                Start now and get <span class="text-brand-blue underline decoration-brand-green decoration-2 underline-offset-4 font-extrabold">Any 1 Quarter of Transactions FREE</span> as part of our special offer.
            </p>
        </div>

        {{-- 4 Business Plan Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 items-stretch">

            @foreach($plans as $plan)
                <div class="relative flex flex-col rounded-3xl transition-all duration-300 hover:-translate-y-1.5
                    {{ $plan['highlighted']
                        ? 'bg-white border-2 border-brand-green shadow-2xl shadow-brand-green/20 ring-4 ring-brand-green/10 lg:scale-[1.03] z-10'
                        : 'bg-white border border-gray-200/90 shadow-card hover:shadow-card-hover hover:border-brand-blue/30'
                    }}"
                >
                    {{-- Recommended / Popular Badge --}}
                    @if($plan['highlighted'])
                        <div class="absolute -top-4 left-1/2 -translate-x-1/2">
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-brand-green text-white text-xs font-bold shadow-md tracking-wider uppercase">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                                Most Popular
                            </span>
                        </div>
                    @endif

                    <div class="p-6 sm:p-8 flex-1 flex flex-col justify-between">

                        <div>
                            {{-- Plan Header --}}
                            <div class="mb-5 text-center {{ $plan['highlighted'] ? 'pt-2' : '' }}">
                                <h3 class="text-xl sm:text-2xl font-extrabold text-brand-blue">
                                    {{ $plan['name'] }}
                                </h3>
                                <p class="text-xs sm:text-sm font-medium text-gray-500 mt-1">
                                    {{ $plan['subtitle'] }}
                                </p>
                            </div>

                            {{-- Price --}}
                            <div class="mb-6 text-center">
                                <div class="flex items-baseline justify-center gap-1">
                                    @if(filled($plan['currency'] ?? null))
                                        <span class="text-lg font-bold text-gray-900">{{ $plan['currency'] }}</span>
                                    @endif
                                    <span class="text-4xl sm:text-5xl font-black text-gray-900 tracking-tight">{{ $plan['price'] }}</span>
                                    @if(filled($plan['period'] ?? null))
                                        <span class="text-xs sm:text-sm font-medium text-gray-500">{{ $plan['period'] }}</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Feature Breakdown --}}
                            <ul class="space-y-3.5 border-t border-gray-100 pt-6 mb-8" role="list">
                                @foreach($plan['features'] as $feature)
                                    <li class="flex items-start gap-2.5 text-xs sm:text-sm text-gray-700 font-medium">
                                        <span class="w-4 h-4 rounded-full bg-brand-green/15 text-brand-green flex items-center justify-center flex-shrink-0 mt-0.5">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </span>
                                        <span class="whitespace-normal lg:whitespace-pre-line">{!! preg_replace('/(\$\d+(?:\.\d+)?|\d+(?:,\d{3})*-\d+(?:,\d{3})*|\d+(?:,\d{3})*\+|Up to \d+(?:,\d{3})*)/', '<strong class="font-bold text-gray-900">$1</strong>', e($feature)) !!}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- CTA Button --}}
                        @php
                            $businessPlanCode = match ($plan['id']) {
                                'starter' => 'biz_starter',
                                'standard' => 'biz_standard',
                                'growth' => 'biz_growth',
                                default => '',
                            };
                        @endphp
                        <div class="mt-4">
                            @if($plan['id'] === 'enterprise')
                                <x-ui.button
                                    type="button"
                                    variant="{{ $plan['highlighted'] ? 'secondary' : 'outline' }}"
                                    size="md"
                                    @click="$dispatch('open-enterprise-sales-modal')"
                                    class="w-full justify-center shadow-sm hover:scale-[1.02] transition-transform duration-200"
                                >
                                    {{ $plan['cta_label'] }}
                                </x-ui.button>
                            @else
                                <x-ui.button
                                    type="button"
                                    variant="{{ $plan['highlighted'] ? 'secondary' : 'outline' }}"
                                    size="md"
                                    @click="$dispatch('open-sign-in-modal', { userType: 'Business', planCode: '{{ $businessPlanCode }}' })"
                                    class="w-full justify-center shadow-sm hover:scale-[1.02] transition-transform duration-200"
                                >
                                    {{ $plan['cta_label'] }}
                                </x-ui.button>
                            @endif
                        </div>

                    </div>
                </div>
            @endforeach

        </div>

    </x-ui.container>
</section>
