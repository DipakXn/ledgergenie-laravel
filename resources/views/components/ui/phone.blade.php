@props([
    'name' => 'phone',
    'id' => 'phone',
    'value' => '',
    'label' => 'Phone Number',
    'required' => false,
    'placeholder' => '+1 (555) 000-0000',
])

<div class="phone-input-container w-full">
    @if(!empty($label) && $label !== 'false')
        <label for="{{ $id }}_display" class="block text-sm font-medium text-gray-700 mb-1.5">
            {{ $label }} @if($required)<span class="text-red-500">*</span>@endif
        </label>
    @endif

    <div class="relative rounded-xl">
        {{-- Hidden input that actually gets submitted containing E.164 format --}}
        <input 
            type="hidden" 
            name="{{ $name }}" 
            id="{{ $id }}" 
            value="{{ old($name, $value) }}"
            @if($required) required @endif
        >

        {{-- Visible tel input --}}
        <input
            type="tel"
            id="{{ $id }}_display"
            data-phone-input="{{ $id }}"
            data-hidden-input-id="{{ $id }}"
            value="{{ old($name, $value) }}"
            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-gray-900 text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-brand-blue focus:border-transparent transition-all"
            placeholder="{{ $placeholder }}"
            autocomplete="tel"
            {{ $attributes->whereDoesntStartWith(['class', 'name', 'id', 'value', 'placeholder', 'required']) }}
        >
    </div>

    {{-- Error message container for client-side validation --}}
    <p class="phone-error-msg mt-1.5 hidden text-xs text-red-600 flex items-center gap-1" id="{{ $id }}_client_error">
        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
        </svg>
        <span class="error-text">Please enter a valid phone number.</span>
    </p>

    @error($name)
        <p class="mt-1.5 text-xs text-red-600 flex items-center gap-1" id="{{ $id }}_server_error">
            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            {{ $message }}
        </p>
    @enderror
</div>
