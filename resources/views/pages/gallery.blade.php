@extends('layouts.app')

@section('title', 'Gallery')
@section('meta_description', 'Learning in action — training programmes, community activities, and Anand Vinod Dhumal’s professional journey.')

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'Moments',
    'title' => 'Learning in Action',
    'subtitle' => 'Explore moments with training programmes, community activities and Mr. Anand Dhumal’s professional journey.',
    'image' => asset('images/static/gallery-banner.jpg'),
    'imageAlt' => 'Gallery of learning moments',
    'objectPosition' => 'object-[68%_center]',
])

{{-- Small section above gallery --}}
<section class="relative overflow-hidden border-b border-gold-100 bg-gradient-to-r from-gold-50 via-white to-gold-100/70 py-10 sm:py-12">
    <div class="container-site relative flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
        <div class="max-w-xl">
            <p class="eyebrow mb-1">Inside the room</p>
            <h2 class="font-display text-2xl text-ink sm:text-3xl">Moments of <span class="text-gradient-gold">presence &amp; practice</span></h2>
            <p class="mt-2 text-sm text-ink-soft sm:text-base">Captured from corporate workshops, team sessions, and mindful leadership experiences.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach (['Workshops', 'Teams', 'Mindfulness'] as $tag)
                <span class="rounded-full border border-gold-200 bg-white px-3 py-1.5 text-xs font-semibold uppercase tracking-wider text-gold-700">{{ $tag }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- Gallery grid --}}
<section class="section-pad relative overflow-hidden bg-white/80" aria-labelledby="gallery-grid-heading">
    <div class="pointer-events-none absolute -right-10 top-16 h-44 w-44 rounded-full bg-gold-100/70 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative mb-6 max-w-2xl text-center">
        <p class="eyebrow">Visual stories</p>
        <h2 id="gallery-grid-heading" class="section-title">Explore the <span class="text-gradient-gold">gallery</span></h2>
    </div>
    <div class="container-site relative grid gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
        @forelse ($galleryItems as $item)
            <figure class="gallery-card group">
                <div class="relative overflow-hidden">
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-[1.05]" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-ink/70 via-ink/10 to-transparent opacity-90 transition group-hover:opacity-100"></div>
                    <figcaption class="absolute inset-x-0 bottom-0 p-4 sm:p-5">
                        <p class="font-display text-lg text-white sm:text-xl">{{ $item->title }}</p>
                        @if ($item->caption)
                            <p class="mt-1 line-clamp-2 text-sm text-gold-100">{{ $item->caption }}</p>
                        @endif
                    </figcaption>
                </div>
            </figure>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-gold-300 bg-gold-50/70 px-6 py-12 text-center">
                <p class="font-display text-xl text-ink">Gallery moments coming soon</p>
                <p class="mt-2 text-sm text-ink-soft">Images will appear here once uploaded from the admin panel.</p>
            </div>
        @endforelse
    </div>
</section>

{{-- Proper section below gallery --}}
<section class="section-pad relative overflow-hidden bg-gradient-to-b from-gold-50 to-white">
    <div class="pointer-events-none absolute -left-12 bottom-8 h-48 w-48 rounded-full bg-gold-200/40 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative grid items-center gap-8 lg:grid-cols-2 lg:gap-12">
        <div>
            <p class="eyebrow">Bring it to your team</p>
            <h2 class="section-title">Create moments like these in <span class="text-gradient-gold">your workplace</span></h2>
            <p class="mt-4 leading-relaxed text-ink-soft">
                From focused workshops to ongoing facilitation, we design experiences that leave teams calmer, clearer, and more connected.
            </p>
            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                @foreach ([
                    ['Corporate workshops', 'Half-day and full-day formats'],
                    ['Team journeys', 'Multi-session facilitation'],
                    ['Leadership cohorts', 'Small-group depth work'],
                    ['On-site or hybrid', 'Flexible delivery options'],
                ] as [$title, $text])
                    <div class="rounded-xl border border-gold-100 bg-white p-4 shadow-sm">
                        <h3 class="font-display text-base text-gold-800">{{ $title }}</h3>
                        <p class="mt-1 text-sm text-ink-soft">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>
        @include('partials.discovery-cta', [
            'eyebrow' => 'Next step',
            'title' => 'Plan a session for your team',
            'text' => 'Tell us your goals and we’ll recommend a workshop or program that fits.',
            'class' => 'w-full max-w-none',
        ])
    </div>
</section>
@endsection
