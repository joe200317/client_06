@extends('layouts.app')

@section('title', $service->title.' | Mind Training Programs')
@section('meta_description', Str::limit($service->short_description ?: strip_tags($service->description), 155))

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'Program',
    'title' => $service->title,
    'subtitle' => $service->short_description,
    'image' => $service->image_url ?? asset('images/static/programs-banner.jpg'),
    'imageAlt' => $service->title.' — Mind Training program',
])

<section class="section-pad relative overflow-hidden bg-white/80" itemscope itemtype="https://schema.org/Service">
    <meta itemprop="name" content="{{ $service->title }}">
    <meta itemprop="description" content="{{ $service->short_description }}">

    <div class="container-site mb-5 flex justify-start">
        <a href="{{ route('services') }}" class="back-link">
            <span aria-hidden="true">←</span> Back to Programs
        </a>
    </div>

    <div class="container-site relative grid items-start gap-7 lg:grid-cols-[1.15fr_0.85fr] lg:gap-8">
        <article>
            @if ($service->image_url)
                <div class="detail-image mb-6 w-full max-w-md sm:max-w-lg">
                    <img
                        src="{{ $service->image_url }}"
                        alt="{{ $service->title }} program visual"
                        class="aspect-[16/10] w-full object-cover"
                        itemprop="image"
                        loading="lazy"
                    >
                    <div class="pointer-events-none absolute inset-0 rounded-[1.5rem] bg-gradient-to-t from-gold-900/20 via-transparent to-transparent" aria-hidden="true"></div>
                </div>
            @endif

            <p class="eyebrow">Program details</p>
            <h2 class="section-title">What you’ll <span class="text-gradient-gold">experience</span></h2>
            <div class="prose prose-stone mt-4 max-w-none text-ink-soft prose-p:leading-relaxed" itemprop="description">
                {!! nl2br(e($service->description)) !!}
            </div>

            <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                <button type="button" class="js-open-booking-modal btn-gold w-full sm:w-auto">Book This Program</button>
                <a href="{{ route('contact') }}" class="btn-outline w-full sm:w-auto">Ask a Question</a>
            </div>
        </article>

        <aside class="space-y-4">
            @include('partials.discovery-cta', [
                'eyebrow' => 'Ready to begin?',
                'title' => 'Start with a discovery call',
                'text' => 'Tell us your goals and we will design a pathway that fits your team or personal growth journey.',
                'class' => 'w-full max-w-none',
            ])

            @if ($related->isNotEmpty())
                <div class="rounded-2xl border border-gold-100 bg-gradient-to-b from-gold-50 to-white p-5 shadow-sm">
                    <h3 class="font-display text-xl text-ink">Related <span class="text-gradient-gold">programs</span></h3>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ($related as $item)
                            <li>
                                <a href="{{ route('services.show', $item) }}" class="flex items-center justify-between gap-2 rounded-xl border border-gold-100 bg-white px-3.5 py-2.5 text-sm font-medium text-gold-800 transition hover:border-gold-300 hover:bg-gold-50">
                                    <span>{{ $item->title }}</span>
                                    <span aria-hidden="true">→</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </div>
</section>
@endsection
