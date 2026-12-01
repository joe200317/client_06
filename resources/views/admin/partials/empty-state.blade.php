@props([
    'title' => 'Nothing here yet',
    'description' => 'There is no data to show right now.',
    'action' => null,
    'actionLabel' => 'Get started',
])

<div class="admin-empty">
    <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-gold-50 text-gold-600">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v8m-4-4h8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>
    </div>
    <h3 class="font-display text-2xl text-ink">{{ $title }}</h3>
    <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">{{ $description }}</p>
    @if ($action)
        <a href="{{ $action }}" class="admin-btn mt-6">{{ $actionLabel }}</a>
    @endif
</div>
