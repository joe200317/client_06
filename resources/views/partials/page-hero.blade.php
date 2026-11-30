@props([
    'title',
    'subtitle' => null,
])

<section class="border-b border-line bg-white">
    <div class="container-site py-14 sm:py-16">
        <p class="eyebrow">Mind Training</p>
        <h1 class="max-w-3xl font-display text-3xl text-ink sm:text-4xl lg:text-5xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-4 max-w-2xl text-base leading-relaxed text-ink-soft sm:text-lg">{{ $subtitle }}</p>
        @endif
    </div>
</section>
