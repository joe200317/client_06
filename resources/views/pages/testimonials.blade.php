@extends('layouts.app')

@section('title', 'Testimonials')
@section('meta_description', 'Hear from professionals and leaders who transformed their focus, resilience, and performance with Mind Training.')

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'Stories',
    'title' => 'Testimonials',
    'subtitle' => 'Direct feedback from professionals who chose clarity over chaos and presence over pressure.',
    'image' => asset('images/static/testimonials-banner.jpg'),
    'imageAlt' => 'Client smiles and shared Mind Training success stories',
    'objectPosition' => 'object-[70%_center]',
])

{{-- Section above slider --}}
<section class="section-pad relative overflow-hidden bg-gradient-to-b from-gold-50/90 to-white">
    <div class="pointer-events-none absolute -left-10 top-8 h-40 w-40 rounded-full bg-gold-200/40 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow">Why voices matter</p>
            <h2 class="section-title">Real people. <span class="text-gradient-gold">Real workplace change.</span></h2>
            <p class="section-subtitle mx-auto">Leaders and teams share how Mind Training sharpened focus, steadied emotions, and improved how they show up every day.</p>
        </div>
        <div class="mt-7 grid gap-4 sm:grid-cols-3">
            @foreach ([
                ['Clarity', 'Decisions feel lighter when the mind is trained.'],
                ['Presence', 'Meetings and conversations become more grounded.'],
                ['Momentum', 'Small daily practices compound into lasting habits.'],
            ] as [$title, $text])
                <article class="rounded-2xl border border-gold-100 bg-white/90 p-5 shadow-sm">
                    <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-full bg-gold-50 text-gold-600">
                        @include('partials.lotus-icon', ['class' => 'h-4 w-4'])
                    </div>
                    <h3 class="font-display text-lg text-gold-800">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Infinite slider --}}
<section class="relative overflow-hidden bg-gradient-to-b from-white via-gold-50/50 to-white py-14 sm:py-16" aria-labelledby="voices-heading">
    <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-gold-300 to-transparent" aria-hidden="true"></div>
    <div class="container-site mb-6 max-w-2xl text-center">
        <p class="eyebrow">Client voices</p>
        <h2 id="voices-heading" class="section-title">Stories that keep <span class="text-gradient-gold">moving forward</span></h2>
        <p class="section-subtitle mx-auto">Hover or click to pause. Move away and the stream continues infinitely.</p>
    </div>

    @if ($testimonials->isEmpty())
        <div class="container-site">
            <p class="text-center text-ink-soft">Testimonials will be published soon.</p>
        </div>
    @else
        @php
            $sliderSet = $testimonials;
            while ($sliderSet->count() < 6) {
                $sliderSet = $sliderSet->concat($testimonials);
            }
        @endphp
        <div id="testimonial-marquee" class="testimonial-marquee cursor-pointer" aria-label="Scrolling testimonials" title="Click to pause or resume">
            <div class="testimonial-marquee-track">
                @foreach ([$sliderSet, $sliderSet] as $loopSet)
                    @foreach ($loopSet as $testimonial)
                        <article class="testimonial-slide card-soft border-gold-100 bg-gradient-to-b from-white to-gold-50/60 p-5 shadow-sm sm:p-6" tabindex="0">
                            <div class="mb-4 flex items-center gap-3">
                                @if ($testimonial->image_url)
                                    <img
                                        src="{{ $testimonial->image_url }}"
                                        alt="{{ $testimonial->name }}"
                                        class="h-14 w-14 shrink-0 rounded-full object-cover ring-4 ring-gold-100"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-gold-100 font-display text-xl text-gold-700 ring-4 ring-gold-50">
                                        {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-ink">{{ $testimonial->name }}</p>
                                    <p class="truncate text-sm text-gold-700">{{ collect([$testimonial->role, $testimonial->company])->filter()->implode(' · ') }}</p>
                                </div>
                            </div>

                            <div class="mb-3 flex gap-0.5 text-gold-500" aria-hidden="true">
                                @for ($i = 0; $i < ($testimonial->rating ?? 5); $i++)
                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>

                            <p class="line-clamp-6 flex-1 text-[15px] leading-relaxed text-ink-soft">“{{ $testimonial->quote }}”</p>
                        </article>
                    @endforeach
                @endforeach
            </div>
        </div>
    @endif
</section>

{{-- Section below --}}
<section class="section-pad relative overflow-hidden bg-gold-50/70">
    <div class="pointer-events-none absolute -right-12 bottom-0 h-48 w-48 rounded-full bg-gold-200/50 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative mb-6 max-w-2xl text-center">
        <p class="eyebrow">All stories</p>
        <h2 class="section-title">Read every <span class="text-gradient-gold">testimonial</span></h2>
        <p class="section-subtitle mx-auto">Browse the full set of client experiences in one place.</p>
    </div>
    <div class="container-site relative grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($testimonials as $testimonial)
            <article class="card-soft flex h-full min-h-[240px] flex-col border-gold-100 bg-gradient-to-b from-white to-gold-50/50 p-6">
                <div class="mb-4 flex items-center gap-3">
                    @if ($testimonial->image_url)
                        <img src="{{ $testimonial->image_url }}" alt="{{ $testimonial->name }}" class="h-14 w-14 shrink-0 rounded-full object-cover ring-4 ring-gold-100">
                    @else
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-gold-100 font-display text-xl text-gold-700">
                            {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <p class="font-semibold text-ink">{{ $testimonial->name }}</p>
                        <p class="text-sm text-gold-700">{{ collect([$testimonial->role, $testimonial->company])->filter()->implode(' · ') }}</p>
                    </div>
                </div>
                <div class="mb-3 flex gap-0.5 text-gold-500">
                    @for ($i = 0; $i < ($testimonial->rating ?? 5); $i++)
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p class="flex-1 text-[15px] leading-relaxed text-ink-soft">“{{ $testimonial->quote }}”</p>
            </article>
        @empty
            <p class="col-span-full text-center text-ink-soft">Testimonials will appear here once published.</p>
        @endforelse
    </div>
</section>

<section class="relative overflow-hidden bg-gradient-to-r from-ink via-gold-900 to-ink">
    <div class="pointer-events-none absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 30% 50%, rgba(212,183,106,0.35), transparent 42%);" aria-hidden="true"></div>
    <div class="container-site relative flex flex-col items-start justify-between gap-5 py-12 sm:flex-row sm:items-center sm:py-14">
        <div>
            <h2 class="font-display text-3xl text-white sm:text-4xl">Ready to write your own <span class="bg-gradient-to-r from-gold-200 to-gold-400 bg-clip-text text-transparent">success story</span>?</h2>
            <p class="mt-2 max-w-xl text-stone-300">Book a discovery session and experience Mind Training for yourself or your team.</p>
        </div>
        <button type="button" class="js-open-booking-modal btn-gold w-full shrink-0 sm:w-auto">Book a Session</button>
    </div>
</section>

@push('scripts')
<script>
    (() => {
        const marquee = document.getElementById('testimonial-marquee');
        if (!marquee) return;
        marquee.addEventListener('click', () => {
            marquee.classList.toggle('is-paused');
        });
    })();
</script>
@endpush
@endsection
