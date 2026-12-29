<x-filament-panels::page>
    <form wire:submit="save">
        {{ $this->form }}

        <div class="mt-6 flex justify-start">
            <x-filament::button
                type="button"
                size="lg"
                color="success"
                wire:click="save"
                @if ($this->requiresEnableConfirmation())
                    wire:confirm="Take the public website offline? Public visitors will see the maintenance page. Admin login and this panel stay available."
                @endif
            >
                Save
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>