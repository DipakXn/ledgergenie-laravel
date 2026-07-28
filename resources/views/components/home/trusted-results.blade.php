{{-- ============================================================
     Trusted Results Section Component
     Reference: Section 3 of Homepage
     ============================================================ --}}
<section class="py-20 bg-surface border-b border-gray-100">
    <x-ui.container size="xl">
        
        <x-ui.section-heading
            title="Trusted Results: What Ledger Genie Delivers"
            description="Real metrics from accounting professionals using our platform"
            align="center"
            class="mb-16"
        />

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            
            {{-- Metric Card 1 --}}
            <x-ui.card class="text-left group hover:border-brand-blue/30 transition-all duration-300">
                <div class="text-4xl lg:text-5xl font-black text-brand-blue group-hover:scale-105 transition-transform duration-300">
                    90%
                </div>
                <h3 class="mt-3 text-lg font-bold text-gray-900">
                    Task Automation
                </h3>
                <p class="mt-1 text-sm text-gray-600">
                    Repetitive bookkeeping tasks
                </p>
            </x-ui.card>

            {{-- Metric Card 2 --}}
            <x-ui.card class="text-left group hover:border-brand-green/30 transition-all duration-300">
                <div class="text-4xl lg:text-5xl font-black text-brand-green group-hover:scale-105 transition-transform duration-300">
                    80%
                </div>
                <h3 class="mt-3 text-lg font-bold text-gray-900">
                    Data Entry Reduction
                </h3>
                <p class="mt-1 text-sm text-gray-600">
                    Fewer manual data entry
                </p>
            </x-ui.card>

            {{-- Metric Card 3 --}}
            <x-ui.card class="text-left group hover:border-brand-blue/30 transition-all duration-300">
                <div class="text-4xl lg:text-5xl font-black text-brand-blue group-hover:scale-105 transition-transform duration-300">
                    99%
                </div>
                <h3 class="mt-3 text-lg font-bold text-gray-900">
                    Categorization Accuracy
                </h3>
                <p class="mt-1 text-sm text-gray-600">
                    Within first 90 days
                </p>
            </x-ui.card>

            {{-- Metric Card 4 --}}
            <x-ui.card class="text-left group hover:border-brand-green/30 transition-all duration-300">
                <div class="text-4xl lg:text-5xl font-black text-brand-green group-hover:scale-105 transition-transform duration-300">
                    40-50%
                </div>
                <h3 class="mt-3 text-lg font-bold text-gray-900">
                    Faster Closes
                </h3>
                <p class="mt-1 text-sm text-gray-600">
                    Decrease in close time
                </p>
            </x-ui.card>

        </div>

    </x-ui.container>
</section>
