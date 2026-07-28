{{-- ============================================================
     Why Us Hero Component
     Reference: Top Banner of Why Us Page
     ============================================================ --}}
<section class="relative pt-16 pb-20 lg:pt-24 lg:pb-28 bg-gradient-to-b from-surface-2 via-white to-slate-50/50 border-b border-gray-100/80 overflow-hidden">
    
    {{-- Decorative Background Ambient Glows --}}
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-full pointer-events-none overflow-hidden" aria-hidden="true">
        <div class="absolute -top-24 left-1/4 w-96 h-96 bg-brand-blue/5 rounded-full blur-3xl"></div>
        <div class="absolute top-10 right-1/4 w-80 h-80 bg-brand-green/5 rounded-full blur-3xl"></div>
    </div>

    <x-ui.container size="xl" class="relative z-10">
        <div class="max-w-4xl mx-auto text-center space-y-6">
            
            {{-- Eyebrow Pill --}}
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-blue/10 border border-brand-blue/20 text-brand-blue font-semibold text-xs uppercase tracking-wider shadow-xs">
                <span class="w-2 h-2 rounded-full bg-brand-green animate-pulse"></span>
                <span>Why Choose Us</span>
            </div>

            {{-- Main Page Title --}}
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-brand-blue tracking-tight leading-tight">
                Why Ledger Genie
            </h1>

            {{-- Subtitle Statement --}}
            <p class="text-lg sm:text-xl lg:text-2xl font-medium text-slate-600 max-w-3xl mx-auto leading-relaxed">
                Your financial records deserve a platform that protects accuracy, consistency, and control
            </p>

        </div>
    </x-ui.container>
</section>
