<x-filament-panels::page>
    @include('filament.clusters.smtp-settings.partials.status-banner', [
        'enabled' => (bool) ($data['enabled'] ?? false),
    ])

    <form wire:submit="save" class="lg-smtp-form">
        {{ $this->form }}

        <div class="mt-6 flex justify-end">
            <x-filament::button type="submit" size="lg">
                Save SMTP Settings
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
