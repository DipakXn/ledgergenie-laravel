@props([
    'sectionId' => 'blog-newsletter',
    'emailInputId' => 'newsletter-email',
    'honeypotInputId' => 'newsletter_website',
])

<section id="{{ $sectionId }}" class="pb-12 pt-2">
    <x-ui.container size="xl">
        <div class="relative overflow-hidden rounded-3xl bg-brand-blue px-6 py-12 shadow-card-hover sm:px-12 sm:py-14">
            <div class="pointer-events-none absolute -left-20 -top-20 h-72 w-72 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-24 right-10 h-80 w-80 rounded-full border border-brand-green/30"></div>
            <div class="pointer-events-none absolute right-1/3 top-10 h-3 w-3 rounded-full bg-brand-green"></div>

            <div class="relative z-10 grid grid-cols-1 items-center gap-8 lg:grid-cols-12">
                <div class="text-white lg:col-span-7">
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-indigo-100">
                        <span class="h-2 w-2 rounded-full bg-brand-green"></span>
                        <span>The Autonomous Ledger Digest</span>
                    </div>
                    <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl lg:text-4xl">
                        Get Weekly AI Bookkeeping &amp; Close Checklists in Your Inbox
                    </h2>
                    <p class="mt-3 max-w-xl text-sm text-indigo-100/90 sm:text-base">
                        Join 14,500+ Controllers, CPAs, and CAS firm partners receiving practical workflows on automated reconciliation, OCR accuracy, and ERP sync hygiene.
                    </p>
                </div>

                <div class="lg:col-span-5">
                    <form method="post" action="{{ route('blogs.subscribe') }}" class="relative flex flex-col gap-2 rounded-2xl border border-white/15 bg-white/10 p-2 sm:flex-row">
                        @csrf
                        <div aria-hidden="true" class="absolute left-[-10000px] top-auto h-px w-px overflow-hidden">
                            <label for="{{ $honeypotInputId }}">Website</label>
                            <input
                                type="text"
                                id="{{ $honeypotInputId }}"
                                name="website"
                                tabindex="-1"
                                autocomplete="off"
                                value=""
                            >
                        </div>
                        <label for="{{ $emailInputId }}" class="sr-only">Email address</label>
                        <input
                            id="{{ $emailInputId }}"
                            type="email"
                            name="email"
                            required
                            value="{{ old('email') }}"
                            placeholder="you@accountingfirm.com"
                            autocomplete="email"
                            class="flex-1 rounded-xl bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-green"
                        >
                        <button type="submit" class="whitespace-nowrap rounded-xl bg-brand-green px-6 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-brand-green-dark">
                            Subscribe Free
                        </button>
                    </form>
                    @error('email')
                        <p class="mt-2.5 px-1 text-[11px] font-medium text-red-200">{{ $message }}</p>
                    @enderror
                    @if(session('newsletter_status'))
                        <p class="mt-2.5 px-1 text-[11px] font-medium text-[#b7f0b9]">{{ session('newsletter_status') }}</p>
                    @else
                        <p class="mt-2.5 px-1 text-[11px] text-indigo-200">Zero spam. Unsubscribe in one click. SOC 2 Type II compliant privacy.</p>
                    @endif
                </div>
            </div>
        </div>
    </x-ui.container>
</section>