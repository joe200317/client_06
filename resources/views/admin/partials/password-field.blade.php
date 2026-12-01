@props([
    'name' => 'password',
    'label' => 'Password',
    'id' => null,
    'required' => true,
    'autocomplete' => 'new-password',
    'class' => 'admin-input',
])

@php
    $fieldId = $id ?? $name;
@endphp

<div>
    <label class="mb-1 block text-sm font-medium" for="{{ $fieldId }}">{{ $label }}</label>
    <div class="relative">
        <input
            id="{{ $fieldId }}"
            type="password"
            name="{{ $name }}"
            class="{{ $class }} pr-12"
            @required($required)
            autocomplete="{{ $autocomplete }}"
        >
        <button
            type="button"
            class="js-toggle-password absolute inset-y-0 right-0 inline-flex w-12 items-center justify-center text-slate-500 transition hover:text-gold-700"
            data-target="{{ $fieldId }}"
            aria-label="Show password"
            aria-pressed="false"
        >
            <svg class="js-eye-open h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>
                <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
            </svg>
            <svg class="js-eye-closed hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.6 10.6A3 3 0 0012 15a3 3 0 002.4-4.8M9.9 5.2A10.4 10.4 0 0112 5c6 0 9.5 7 9.5 7a17.7 17.7 0 01-3.2 3.9M6.1 6.1A17.5 17.5 0 002.5 12S6 19 12 19a10.6 10.6 0 004.1-.8"/>
            </svg>
        </button>
    </div>
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
