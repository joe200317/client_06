@extends('layouts.app')

@section('title', 'Corporate Mind Training & Leadership Wellness Programs')
@section('meta_description', 'Mind Training delivers SEO-ready corporate mind wellness programs for leadership excellence — improve focus, emotional balance, productivity, and sustainable high performance for professionals and teams across India.')

@section('content')
{{-- Full-bleed golden hero --}}
<section class="hero-panel relative min-h-[78vh] overflow-hidden sm:min-h-[82vh] lg:min-h-[88vh]">
    <div class="absolute inset-0">
        <img
            src="{{ asset('images/static/hero-meditation.jpg') }}"
            alt="Mindful meditation at sunrise for corporate mind wellness"
            class="h-full w-full object-cover object-[68%_center] sm:object-[72%_center] lg:object-center"
            width="2000"
            height="1200"
            fetchpriority="high"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-ink/88 via-ink/55 to-ink/20 sm:from-ink/82 sm:via-ink/45 sm:to-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-ink/70 via-transparent to-ink/25"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_15%_40%,rgba(212,183,106,0.22),transparent_45%)]"></div>
    </div>

    <div class="container-site relative flex min-h-[78vh] flex-col justify-between gap-10 py-12 sm:min-h-[82vh] sm:justify-center sm:gap-0 sm:py-16 lg:min-h-[88vh] lg:py-20">
        <div class="max-w-xl animate-[fadeUp_0.8s_ease-out_both] sm:max-w-2xl lg:max-w-3xl">
            <p class="mb-3 inline-flex max-w-full items-center gap-2 rounded-full border border-gold-300/40 bg-gold-500/20 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-gold-100 backdrop-blur-sm sm:text-xs sm:tracking-[0.22em]">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-gold-300" aria-hidden="true"></span>
                <span class="truncate">Mind Training · Corporate Mind Wellness</span>
            </p>
            <h1 class="font-display text-[1.75rem] leading-[1.2] text-balance text-white sm:text-4xl lg:text-5xl">
                Mind Training for
                <span class="bg-gradient-to-r from-gold-200 via-gold-300 to-gold-100 bg-clip-text text-transparent">Leadership Excellence</span>
            </h1>

            {{-- Desktop/tablet: keep content grouped under the title --}}
            <div class="mt-5 hidden sm:block">
                <p class="max-w-xl text-base leading-relaxed text-stone-100 lg:text-lg">
                    Practical corporate mind wellness programs that train focus, emotional balance, and decision clarity — so professionals and teams deliver sustainable high performance without burnout.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                    <button type="button" class="js-open-booking-modal btn-gold w-full sm:w-auto">Book 1 to 1 Session</button>
                    <a href="{{ route('services') }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md border border-gold-200/60 bg-white/5 px-6 py-3 text-sm font-semibold text-gold-50 backdrop-blur-sm transition hover:-translate-y-0.5 hover:border-gold-100 hover:bg-gold-500/20 sm:w-auto">
                        Explore Programs
                    </a>
                </div>
                <ul class="mt-8 grid gap-2 text-sm text-stone-100 sm:grid-cols-3 sm:gap-3" aria-label="Program highlights">
                    @foreach (['Evidence-informed methods', 'Corporate & 1-to-1 formats', 'Results-focused coaching'] as $highlight)
                        <li class="flex items-center gap-2 rounded-lg border border-white/15 bg-ink/25 px-3 py-2 backdrop-blur-sm">
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-gold-300" aria-hidden="true"></span>
                            <span class="leading-snug">{{ $highlight }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Mobile: description + CTAs + chips sit at the bottom for breathing space --}}
        <div class="max-w-xl animate-[fadeUp_0.9s_ease-out_both] sm:hidden">
            <p class="text-sm leading-relaxed text-stone-100">
                Practical corporate mind wellness programs that train focus, emotional balance, and decision clarity — so professionals and teams deliver sustainable high performance without burnout.
            </p>
            <div class="mt-5 flex flex-col gap-3">
                <button type="button" class="js-open-booking-modal btn-gold w-full">Book 1 to 1 Session</button>
                <a href="{{ route('services') }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md border border-gold-200/60 bg-white/5 px-6 py-3 text-sm font-semibold text-gold-50 backdrop-blur-sm transition hover:border-gold-100 hover:bg-gold-500/20">
                    Explore Programs
                </a>
            </div>
            <ul class="mt-5 grid gap-2 text-sm text-stone-100" aria-label="Program highlights">
                @foreach (['Evidence-informed methods', 'Corporate & 1-to-1 formats', 'Results-focused coaching'] as $highlight)
                    <li class="flex items-center gap-2 rounded-lg border border-white/15 bg-ink/25 px-3 py-2 backdrop-blur-sm">
                        <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-gold-300" aria-hidden="true"></span>
                        <span class="leading-snug">{{ $highlight }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

{{-- Trust / stats --}}
<section class="stat-strip relative overflow-hidden border-t-4 border-t-gold-500" aria-label="Mind Training impact statistics">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(176,141,34,0.1),transparent_35%),radial-gradient(circle_at_bottom_right,rgba(196,160,53,0.12),transparent_40%)]" aria-hidden="true"></div>
    <div class="container-site relative grid grid-cols-2 gap-3 py-8 sm:gap-4 lg:grid-cols-4 lg:py-9">
        @foreach ([
            ['500+', 'Professionals trained'],
            ['50+', 'Corporate workshops'],
            ['10+', 'Years facilitating'],
            ['4.9★', 'Client satisfaction'],
        ] as [$num, $label])
            <div class="rounded-2xl border border-gold-100 bg-gradient-to-br from-white via-gold-50/80 to-gold-100/50 p-4 text-center shadow-sm transition hover:-translate-y-0.5 hover:border-gold-300 hover:shadow-md lg:text-left">
                <p class="font-display text-3xl text-gradient-gold sm:text-4xl">{{ $num }}</p>
                <p class="mt-1.5 text-sm leading-snug text-ink-soft">{{ $label }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Living quote band --}}
<section class="relative overflow-hidden bg-gradient-to-r from-gold-800 via-gold-700 to-gold-900 py-8 sm:py-10" aria-label="Mind Training philosophy">
    <div class="pointer-events-none absolute -left-8 top-0 text-gold-500/20" aria-hidden="true">
        @include('partials.lotus-icon', ['class' => 'h-28 w-28'])
    </div>
    <div class="container-site relative text-center">
        <p class="font-display text-2xl leading-snug text-gold-50 sm:text-3xl">
            “Excellence is a practice — and the <span class="bg-gradient-to-r from-gold-100 to-gold-300 bg-clip-text text-transparent">mind</span> is where it begins.”
        </p>
        <p class="mt-2 text-sm uppercase tracking-[0.22em] text-gold-200">Mind Training Philosophy</p>
    </div>
</section>

{{-- Who it's for --}}
<section class="section-pad relative overflow-hidden" aria-labelledby="audience-heading">
    <div class="container-site relative">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow">Who we serve</p>
            <h2 id="audience-heading" class="section-title">Built for <span class="text-gradient-gold">ambitious professionals</span> &amp; teams</h2>
            <p class="section-subtitle mx-auto">Whether you lead a team, run a company, or want sharper personal performance — Mind Training meets you where work gets real.</p>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Founders', 'Stay clear when every decision feels high-stakes.', asset('images/static/meeting.jpg')],
                ['Managers', 'Lead meetings with calm presence and sharper focus.', asset('images/static/collaboration.jpg')],
                ['Teams', 'Build shared language for stress, trust, and delivery.', asset('images/static/teamwork.jpg')],
                ['Individuals', 'Train attention, resilience, and daily high-performance habits.', asset('images/static/calm.jpg')],
            ] as [$title, $text, $img])
                <article class="group overflow-hidden rounded-2xl border border-gold-100 bg-white shadow-sm transition hover:-translate-y-1 hover:border-gold-300 hover:shadow-lg hover:shadow-gold-200/40">
                    <div class="aspect-[5/3] overflow-hidden">
                        <img src="{{ $img }}" alt="{{ $title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                    </div>
                    <div class="p-4">
                        <h3 class="font-display text-lg text-ink">{{ $title }}</h3>
                        <p class="mt-1 text-sm leading-relaxed text-ink-soft">{{ $text }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- How it works --}}
<section class="section-pad relative overflow-hidden bg-white/70" aria-labelledby="process-heading">
    <div class="pointer-events-none absolute left-1/2 top-0 h-40 w-40 -translate-x-1/2 rounded-full bg-gold-100/70 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow">How it works</p>
            <h2 id="process-heading" class="section-title">A clear path from <span class="text-gradient-gold">awareness</span> to lasting habits</h2>
            <p class="section-subtitle mx-auto">Three practical stages that turn mindfulness into everyday leadership performance.</p>
        </div>
        <div class="mt-8 grid gap-4 md:grid-cols-3">
            @foreach ([
                ['01', 'Assess', 'Identify attention leaks, stress patterns, and decision friction in your real workday.'],
                ['02', 'Train', 'Practice focus, breath, and cognitive tools with guided facilitation and accountability.'],
                ['03', 'Embed', 'Install habits that stick in meetings, deadlines, and leadership conversations.'],
            ] as [$step, $title, $text])
                <article class="relative overflow-hidden rounded-2xl border border-gold-200 bg-gradient-to-b from-gold-50 to-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gold-400 hover:shadow-md sm:p-6">
                    <span class="font-display text-4xl text-gradient-gold">{{ $step }}</span>
                    <h3 class="mt-2 font-display text-xl text-ink">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Programs --}}
<section class="section-pad relative overflow-hidden bg-gold-50/70" id="programs" aria-labelledby="programs-heading">
    <div class="pointer-events-none absolute -right-24 top-10 h-64 w-64 rounded-full bg-gold-200/40 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-16 bottom-10 h-52 w-52 rounded-full bg-gold-300/25 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow">Choose your path</p>
            <h2 id="programs-heading" class="section-title">Programs for <span class="text-gradient-gold">personal &amp; organizational</span> growth</h2>
            <p class="section-subtitle mx-auto">
                From one-to-one leadership coaching to full-team corporate journeys — pick the format that fits your goals.
            </p>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($services as $service)
                <a href="{{ route('services.show', $service) }}" class="path-card group">
                    <div class="relative aspect-[16/10] overflow-hidden bg-gold-100">
                        @if ($service->image_url)
                            <img src="{{ $service->image_url }}" alt="{{ $service->title }} — Mind Training program" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.06]" loading="lazy">
                        @else
                            <div class="flex h-full items-center justify-center text-gold-500">
                                @include('partials.lotus-icon', ['class' => 'h-10 w-10'])
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-ink/45 via-transparent to-transparent opacity-80"></div>
                        <span class="absolute bottom-3 left-3 rounded-full bg-white/90 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-gold-700 backdrop-blur-sm">Program</span>
                    </div>
                    <div class="flex flex-1 flex-col p-4 sm:p-5">
                        <h3 class="font-display text-xl text-ink transition group-hover:text-gold-800">{{ $service->title }}</h3>
                        <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-ink-soft">{{ $service->short_description }}</p>
                        <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-gold-700 transition group-hover:gap-2 group-hover:text-gold-800">
                            Learn more
                            <span aria-hidden="true">→</span>
                        </span>
                    </div>
                </a>
            @empty
                <p class="col-span-full text-center text-ink-soft">Programs will appear here once added from the admin panel.</p>
            @endforelse
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('services') }}" class="btn-outline">View All Programs</a>
        </div>
    </div>
</section>

{{-- About --}}
<section class="section-pad relative overflow-hidden bg-white/80" aria-labelledby="about-heading">
    <div class="pointer-events-none absolute -left-10 top-20 h-48 w-48 rounded-full bg-gold-100/80 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative grid items-center gap-8 lg:grid-cols-[0.85fr_1.15fr] lg:gap-12">
        <div class="relative mx-auto w-full max-w-[280px] sm:max-w-[320px] lg:mx-0 lg:max-w-[340px]">
            <div class="absolute -inset-2 rounded-[2rem] bg-gradient-to-br from-gold-300 via-gold-100 to-gold-400 opacity-70 blur-[1px]" aria-hidden="true"></div>
            <div class="relative overflow-hidden rounded-[1.75rem] border border-gold-200 bg-gold-50 shadow-lg shadow-gold-200/50">
                <img
                    src="{{ asset('images/static/facilitator.jpg') }}"
                    alt="Mind Training facilitator guiding leadership wellness practice"
                    class="aspect-[4/5] w-full object-cover"
                    loading="lazy"
                >
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-gold-900/85 via-gold-900/35 to-transparent p-4">
                    <p class="font-display text-base leading-snug text-gold-50 sm:text-lg">Clarity under pressure starts with a trained mind.</p>
                </div>
            </div>
            <div class="absolute -bottom-3 -right-3 hidden rounded-2xl border border-gold-200 bg-white px-3 py-2 shadow-md sm:block">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-gold-600">Since</p>
                <p class="font-display text-lg text-ink">2014+</p>
            </div>
        </div>
        <div>
            <p class="eyebrow">About Mind Training</p>
            <h2 id="about-heading" class="section-title">Train the mind that <span class="text-gradient-gold">leads everything else</span></h2>
            <p class="mt-4 leading-relaxed text-ink-soft">
                For years we have helped professionals, founders, and leadership teams master focus, reframe stress, and build habits that support clarity under pressure. Our corporate mind wellness approach is practical, structured, and built for real workplaces.
            </p>
            <div class="mt-6 grid gap-3 sm:grid-cols-3">
                @foreach ([
                    ['Clarity', 'Transparent priorities and decisions.'],
                    ['Support', 'Facilitators with you through the journey.'],
                    ['Results', 'Tools that change the workday.'],
                ] as [$title, $text])
                    <div class="rounded-xl border border-gold-100 bg-gradient-to-b from-gold-50 to-white p-4">
                        <h3 class="font-display text-lg text-gold-800">{{ $title }}</h3>
                        <p class="mt-1 text-sm leading-relaxed text-ink-soft">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
            <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                <a href="{{ route('about') }}" class="btn-gold w-full sm:w-auto">About Us</a>
                <a href="{{ route('mission-vision') }}" class="btn-outline w-full sm:w-auto">Mission &amp; Vision</a>
            </div>
        </div>
    </div>
</section>

{{-- Outcomes strip --}}
<section class="relative overflow-hidden border-y border-gold-100 bg-gradient-to-r from-ink via-gold-900 to-ink py-8" aria-label="Training outcomes">
    <div class="container-site relative grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Focus that holds', 'Protect attention across deep work and meetings.'],
            ['Calm under load', 'Respond instead of react when pressure rises.'],
            ['Clear decisions', 'Cut through noise with trained judgment.'],
            ['Team presence', 'Communicate with empathy and steadiness.'],
        ] as [$title, $text])
            <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-3 backdrop-blur-sm">
                <p class="font-display text-lg text-gold-200">{{ $title }}</p>
                <p class="mt-1 text-sm text-stone-300">{{ $text }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Why choose --}}
<section class="section-pad relative overflow-hidden bg-gradient-to-b from-gold-50/90 to-white/80" aria-labelledby="why-heading">
    <div class="pointer-events-none absolute right-0 top-0 h-64 w-64 rounded-full bg-gold-200/40 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative grid gap-8 lg:grid-cols-2 lg:gap-12">
        <div>
            <p class="eyebrow">Why Mind Training</p>
            <h2 id="why-heading" class="section-title">Real workplace <span class="text-gradient-gold">transformation</span></h2>
            <p class="mt-4 leading-relaxed text-ink-soft">
                Excellence is a practice. Our leadership wellness programs combine mindfulness, cognitive tools, and high-performance habits so change is not temporary motivation — it becomes how you work and lead every day.
            </p>
            <div class="mt-5 rounded-2xl border border-gold-200 bg-white/90 p-4 shadow-sm">
                <p class="text-sm leading-relaxed text-ink-soft">Ideal for founders, managers, and teams who want sharper focus, calmer communication, and sustainable performance without burnout.</p>
            </div>
            <a href="{{ route('contact') }}" class="btn-dark mt-6 w-full sm:w-auto">Talk to Our Team</a>
        </div>
        <div class="grid gap-3 sm:grid-cols-2">
            @foreach ([
                ['Better Focus', 'Protect attention and execute with depth.'],
                ['Higher Productivity', 'Prioritize clearly without burnout.'],
                ['Stronger Teams', 'Communicate with presence and trust.'],
                ['Emotional Balance', 'Stay steady under workplace pressure.'],
                ['Leadership Growth', 'Lead with calm authority.'],
                ['Sustainable Habits', 'Practices that fit real work life.'],
            ] as [$title, $text])
                <div class="rounded-xl border border-gold-200/80 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-gold-400 hover:shadow-md">
                    <div class="mb-2 flex h-8 w-8 items-center justify-center rounded-full bg-gold-50 text-gold-600">
                        @include('partials.lotus-icon', ['class' => 'h-3.5 w-3.5'])
                    </div>
                    <h3 class="font-display text-base text-gold-800">{{ $title }}</h3>
                    <p class="mt-1 text-sm leading-relaxed text-ink-soft">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Testimonials --}}
<section class="section-pad relative overflow-hidden bg-white/75" aria-labelledby="testimonials-heading">
    <div class="container-site relative">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow">Testimonials</p>
            <h2 id="testimonials-heading" class="section-title">What professionals <span class="text-gradient-gold">say</span></h2>
            <p class="section-subtitle mx-auto">Real feedback from participants who strengthened focus, leadership presence, and emotional wellness at work.</p>
        </div>
        <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($testimonials as $testimonial)
                <article class="card-soft flex h-full flex-col border-gold-100 bg-gradient-to-b from-white to-gold-50/50 p-5 sm:p-6">
                    <div class="mb-4 flex items-center gap-3">
                        @if ($testimonial->image_url)
                            <img src="{{ $testimonial->image_url }}" alt="{{ $testimonial->name }}" class="h-14 w-14 rounded-full object-cover ring-4 ring-gold-100" loading="lazy">
                        @else
                            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-gold-100 font-display text-xl text-gold-700">
                                {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="font-semibold text-ink">{{ $testimonial->name }}</p>
                            <p class="mt-0.5 truncate text-sm text-gold-700">
                                {{ collect([$testimonial->role, $testimonial->company])->filter()->implode(' · ') }}
                            </p>
                        </div>
                    </div>
                    <div class="mb-2 text-gold-500" aria-hidden="true">★★★★★</div>
                    <p class="line-clamp-5 flex-1 text-[15px] leading-relaxed text-ink-soft">“{{ $testimonial->quote }}”</p>
                </article>
            @empty
                <p class="col-span-full text-center text-ink-soft">Testimonials will appear here once published.</p>
            @endforelse
        </div>
        <div class="mt-8 text-center">
            <a href="{{ route('testimonials') }}" class="btn-outline">Read More Stories</a>
        </div>
    </div>
</section>

{{-- Insights --}}
<section class="section-pad bg-gold-50/60" aria-labelledby="insights-heading">
    <div class="container-site">
        <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p class="eyebrow">Insights</p>
                <h2 id="insights-heading" class="section-title">Leadership &amp; <span class="text-gradient-gold">mindfulness</span> articles</h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-soft sm:text-base">
                    Practical guidance on focus training, emotional wellness, and high-performance habits.
                </p>
            </div>
            <a href="{{ route('blogs') }}" class="text-sm font-semibold text-gold-700 transition hover:text-gold-800">View all articles →</a>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 md:grid-cols-3">
            @forelse ($blogs as $blog)
                <a href="{{ route('blogs.show', $blog) }}" class="card-soft group overflow-hidden border-gold-100 transition hover:-translate-y-1 hover:border-gold-300 hover:shadow-lg hover:shadow-gold-200/30">
                    <div class="aspect-[16/10] bg-gold-100">
                        @if ($blog->image_url)
                            <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" loading="lazy">
                        @endif
                    </div>
                    <div class="p-4 sm:p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-gold-600">
                            {{ $blog->category ?? 'Mindfulness' }}
                            @if ($blog->published_at)
                                · {{ $blog->published_at->format('d M Y') }}
                            @endif
                        </p>
                        <h3 class="mt-2 font-display text-xl text-ink">{{ $blog->title }}</h3>
                        <p class="mt-2 line-clamp-2 text-sm text-ink-soft">{{ $blog->excerpt }}</p>
                    </div>
                </a>
            @empty
                <p class="col-span-full text-ink-soft">Blog posts will appear here once published.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- Gallery --}}
<section class="section-pad relative overflow-hidden bg-white/80" aria-labelledby="gallery-heading">
    <div class="pointer-events-none absolute -right-12 bottom-8 h-44 w-44 rounded-full bg-gold-100/70 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative">
        <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p class="eyebrow">Gallery</p>
                <h2 id="gallery-heading" class="section-title">Moments from our <span class="text-gradient-gold">programs</span></h2>
                <p class="mt-2 max-w-xl text-sm text-ink-soft sm:text-base">Workshops, mindfulness sessions, and leadership experiences across industries.</p>
            </div>
            <a href="{{ route('gallery') }}" class="text-sm font-semibold text-gold-700 transition hover:text-gold-800">View gallery →</a>
        </div>
        <div class="mt-8 grid grid-cols-2 gap-3 lg:grid-cols-4">
            @forelse ($galleryItems as $item)
                <figure class="group overflow-hidden rounded-xl border border-gold-100 shadow-sm transition hover:-translate-y-0.5 hover:border-gold-300 hover:shadow-md">
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-[1.04]" loading="lazy">
                </figure>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-gold-300 bg-gold-50/60 px-6 py-10 text-center">
                    <p class="font-display text-xl text-ink">Gallery moments coming soon</p>
                    <p class="mt-2 text-sm text-ink-soft">Program photos will appear here once uploaded from the admin panel.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- CTA band --}}
<section class="relative overflow-hidden bg-gradient-to-r from-ink via-gold-900 to-ink">
    <div class="pointer-events-none absolute inset-0 opacity-35" style="background-image: radial-gradient(circle at 30% 50%, rgba(212,183,106,0.4), transparent 40%), radial-gradient(circle at 80% 20%, rgba(196,160,53,0.25), transparent 35%);" aria-hidden="true"></div>
    <div class="container-site relative flex flex-col items-start justify-between gap-5 py-12 sm:flex-row sm:items-center sm:py-14">
        <div class="max-w-xl">
            <h2 class="font-display text-3xl text-white sm:text-4xl">Ready to train your mind for <span class="bg-gradient-to-r from-gold-200 to-gold-400 bg-clip-text text-transparent">leadership excellence</span>?</h2>
            <p class="mt-3 text-stone-300">Book a discovery session and find the right corporate mind wellness program for you or your organization.</p>
        </div>
        <button type="button" class="js-open-booking-modal btn-gold w-full shrink-0 sm:w-auto">Book a Session</button>
    </div>
</section>
@endsection
