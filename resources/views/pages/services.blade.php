@extends('layouts.app')

@section('title', 'Programs')
@section('meta_description', 'Practical programs with Anand Vinod Dhumal — mindset, communication, youth development, sales, leadership, and life balance.')

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'Programs',
    'title' => 'Practical Skills for Personal and Professional Growth',
    'subtitle' => 'Guided learning and practical exercises to help you find your next step — and move towards it with greater clarity.',
    'image' => asset('images/static/programs-banner.jpg'),
    'imageAlt' => 'Programs by Anand Vinod Dhumal',
    'objectPosition' => 'object-[68%_center]',
])

{{-- Intro / path section above programs --}}
<section class="section-pad relative overflow-hidden bg-white/80" aria-labelledby="path-heading">
    <div class="pointer-events-none absolute -right-16 top-8 h-56 w-56 rounded-full bg-gold-100/70 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow">Your path</p>
            <h2 id="path-heading" class="section-title">Choose the format that fits <span class="text-gradient-gold">your next step</span></h2>
            <p class="section-subtitle mx-auto">Every program trains the same core skills — focus, emotional balance, and leadership presence — in a structure that matches how you work.</p>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-3">
            @foreach ([
                ['01', 'Discover', 'Identify where attention, stress, and decision friction show up in your day.'],
                ['02', 'Train', 'Practice proven tools with facilitation, accountability, and clear progress.'],
                ['03', 'Apply', 'Embed habits into meetings, deadlines, and team conversations.'],
            ] as [$step, $title, $text])
                <article class="rounded-2xl border border-gold-100 bg-gradient-to-b from-gold-50 to-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gold-300 hover:shadow-md">
                    <span class="font-display text-3xl text-gradient-gold">{{ $step }}</span>
                    <h3 class="mt-2 font-display text-xl text-ink">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Program cards --}}
<section class="section-pad bg-gold-50/60" aria-labelledby="programs-list-heading">
    <div class="container-site">
        <div class="mx-auto mb-8 max-w-2xl text-center">
            <p class="eyebrow">All programs</p>
            <h2 id="programs-list-heading" class="section-title">Mind training designed for <span class="text-gradient-gold">real workplaces</span></h2>
            <p class="section-subtitle mx-auto">Browse our offerings and find the journey that matches your goals — from 1-to-1 coaching to full-team corporate sessions.</p>
        </div>

        <div class="grid gap-4 sm:gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($services as $service)
                <a href="{{ route('services.show', $service) }}" class="path-card group">
                    <div class="relative aspect-[16/10] overflow-hidden bg-gold-100">
                        @if ($service->image_url)
                            <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.06]" loading="lazy">
                        @else
                            <div class="flex h-full items-center justify-center text-gold-500">
                                @include('partials.lotus-icon', ['class' => 'h-10 w-10'])
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-ink/40 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3 rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-gold-700 backdrop-blur-sm">Program</span>
                    </div>
                    <div class="flex flex-1 flex-col p-4 sm:p-5">
                        <h2 class="font-display text-xl text-ink transition group-hover:text-gold-800 sm:text-2xl">{{ $service->title }}</h2>
                        <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-ink-soft">{{ $service->short_description }}</p>
                        <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-gold-700 transition group-hover:gap-2 group-hover:text-gold-800">
                            Learn more
                            <span aria-hidden="true">→</span>
                        </span>
                    </div>
                </a>
            @empty
                <p class="text-ink-soft md:col-span-2 lg:col-span-3">No programs available yet. Please check back soon.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- Below programs: outcomes + CTA --}}
<section class="section-pad relative overflow-hidden bg-white/80" aria-labelledby="outcomes-heading">
    <div class="pointer-events-none absolute -left-10 top-12 h-48 w-48 rounded-full bg-gold-100/80 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative grid items-center gap-8 lg:grid-cols-2 lg:gap-12">
        <div>
            <p class="eyebrow">What you gain</p>
            <h2 id="outcomes-heading" class="section-title">Outcomes that show up in <span class="text-gradient-gold">everyday work</span></h2>
            <p class="mt-4 leading-relaxed text-ink-soft">
                Our programs are built so change is measurable in focus, communication, and leadership presence — not just during the session, but in the week that follows.
            </p>
            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                @foreach ([
                    ['Sharper focus', 'Protect attention across deep work and meetings.'],
                    ['Calmer decisions', 'Respond with clarity when pressure rises.'],
                    ['Stronger teams', 'Communicate with presence and trust.'],
                    ['Sustainable pace', 'Perform without burning out.'],
                ] as [$title, $text])
                    <div class="rounded-xl border border-gold-100 bg-gradient-to-br from-gold-50 to-white p-4">
                        <h3 class="font-display text-base text-gold-800">{{ $title }}</h3>
                        <p class="mt-1 text-sm text-ink-soft">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        @include('partials.discovery-cta', ['class' => 'w-full max-w-none'])
    </div>
</section>
@endsection
