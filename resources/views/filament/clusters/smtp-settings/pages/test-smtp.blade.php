<x-filament-panels::page>
    @include('filament.clusters.smtp-settings.partials.status-banner', [
        'enabled' => $smtpEnabled,
        'summary' => $smtpSummary,
    ])

    <p class="lg-smtp-test-note">
        This test is sent immediately and is <strong>not queued</strong>. Success and failure both appear as a notification and as a single Email Log.
    </p>

    <form wire:submit="sendTest" class="lg-smtp-form">
        {{ $this->form }}

        <div class="mt-6 flex justify-end">
            <x-filament::button type="submit" size="lg">
                Send test email
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
