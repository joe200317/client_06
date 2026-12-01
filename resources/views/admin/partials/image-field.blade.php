@props([
    'name' => 'image',
    'label' => 'Image',
    'currentUrl' => null,
    'required' => false,
    'maxKb' => 4096,
    'removeName' => 'remove_image',
    'previewClass' => 'h-40 w-full object-cover',
])

@php
    $maxMb = round($maxKb / 1024, 1);
    $fieldId = 'upload-'.preg_replace('/[^a-z0-9_-]+/i', '-', $name);
@endphp

<div class="js-image-upload space-y-2" data-max-kb="{{ $maxKb }}">
    <label class="mb-1 block text-sm font-medium" for="{{ $fieldId }}">{{ $label }}</label>
    <p class="text-xs text-slate-500">Max {{ $maxMb }} MB. New upload automatically replaces the previous image.</p>

    <div class="js-image-preview-wrap group relative {{ $currentUrl ? '' : 'hidden' }} overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
        <img
            src="{{ $currentUrl }}"
            alt="Current {{ strtolower($label) }}"
            class="js-image-preview {{ $previewClass }}"
        >
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink/50 via-ink/10 to-transparent opacity-0 transition group-hover:opacity-100"></div>
        <button
            type="button"
            class="js-clear-image absolute right-3 top-3 inline-flex items-center gap-2 rounded-lg bg-white px-3 py-2 text-sm font-semibold text-red-600 opacity-0 shadow transition group-hover:opacity-100 focus:opacity-100"
            aria-label="Remove image"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 7h12M9 7V5h6v2m-7 3v8m4-8v8m4-8v8M8 7l1 12a2 2 0 002 2h2a2 2 0 002-2l1-12"/>
            </svg>
            Delete
        </button>
    </div>

    <input
        id="{{ $fieldId }}"
        type="file"
        name="{{ $name }}"
        accept="image/*"
        class="js-image-input admin-input"
        @required($required && ! $currentUrl)
    >

    <input type="hidden" name="{{ $removeName }}" value="0" class="js-remove-image-flag">
    <p class="js-image-error hidden text-sm text-red-600"></p>
    @error($name)
        <p class="text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
