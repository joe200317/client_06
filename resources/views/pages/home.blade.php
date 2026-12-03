@extends('layouts.app')

@section('title', 'Home')
@section('meta_description', 'Build a stronger mindset with Anand Vinod Dhumal — practical guidance for confidence, communication, and personal and professional growth.')

@section('content')
{{-- Full-bleed golden hero --}}
<section class="hero-panel relative overflow-hidden">
    <div class="absolute inset-0">
        <img
            src="{{ asset('images/static/hero-meditation.jpg') }}"
            alt="Mindful meditation at sunrise for corporate mind wellness"
            class="h-full w-full object-cover object-[88%_38%] sm:object-[72%_center] lg:object-center"
            width="2000"
            height="1200"
            fetchpriority="high"
        >
        {{-- Mobile: soft top for copy, clear middle for face, dark bottom for buttons --}}
        <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/15 to-black/85 sm:hidden"></div>
        <div class="absolute inset-0 hidden sm:block sm:bg-gradient-to-r sm:from-ink/82 sm:via-ink/45 sm:to-ink/15"></div>
        <div class="absolute inset-0 hidden bg-gradient-to-t from-ink/55 via-transparent to-ink/20 sm:block"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_20%_30%,rgba(212,183,106,0.16),transparent_50%)]"></div>
    </div>

    <div class="container-site relative flex min-h-[100svh] flex-col py-6 sm:min-h-[82vh] sm:justify-center sm:py-16 lg:min-h-[88vh] lg:py-20">
        {{-- Mobile: copy on top --}}
        <div class="relative z-10 w-full max-w-xl animate-[fadeUp_0.8s_ease-out_both] sm:hidden">
            <p class="mb-2.5 inline-flex max-w-[calc(100%-0.5rem)] items-center gap-2 rounded-full border border-gold-300/40 bg-black/35 px-2.5 py-1 text-[9px] font-semibold uppercase tracking-[0.12em] text-gold-100 backdrop-blur-sm">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-gold-300" aria-hidden="true"></span>
                <span class="truncate">Mind Trainer · Mentor · Author · Coach</span>
            </p>
            <h1 class="font-display text-[1.5rem] leading-[1.15] text-balance text-white">
                Build a Stronger Mindset.
                <span class="mt-0.5 block bg-gradient-to-r from-gold-200 via-gold-300 to-gold-100 bg-clip-text text-transparent">Create a Better Future.</span>
            </h1>
            <p class="mt-2.5 max-w-sm text-[13px] leading-relaxed text-stone-100">
                Practical guidance to help you build confidence, improve communication and grow with clarity.
            </p>
        </div>

        {{-- Mobile: open middle so her face stays visible --}}
        <div class="min-h-[12rem] flex-1 sm:hidden" aria-hidden="true"></div>

        {{-- Mobile: CTAs stay at bottom --}}
        <div class="relative z-10 w-full animate-[fadeUp_0.9s_ease-out_both] sm:hidden">
            <div class="flex flex-col gap-3">
                <button type="button" class="js-open-booking-modal btn-gold w-full">Book a Session</button>
                <a href="{{ route('services') }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md border border-gold-200/60 bg-white/10 px-6 py-3 text-sm font-semibold text-gold-50 backdrop-blur-sm transition hover:border-gold-100 hover:bg-gold-500/20">
                    Explore Programs
                </a>
            </div>
        </div>

        {{-- Tablet/desktop: single grouped block --}}
        <div class="hidden w-full max-w-xl animate-[fadeUp_0.8s_ease-out_both] sm:block sm:max-w-2xl lg:max-w-3xl">
            <p class="mb-3 inline-flex max-w-full items-center gap-2 rounded-full border border-gold-300/40 bg-gold-500/20 px-3 py-1 text-xs font-semibold uppercase tracking-[0.22em] text-gold-100 backdrop-blur-sm">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-gold-300" aria-hidden="true"></span>
                <span class="truncate">Mr. Anand Vinod Dhumal · Mind Trainer | Mentor | Author | Coach</span>
            </p>

            <h1 class="font-display text-4xl leading-[1.18] text-balance text-white lg:text-5xl">
                Build a Stronger Mindset.
                <span class="bg-gradient-to-r from-gold-200 via-gold-300 to-gold-100 bg-clip-text text-transparent">Create a Better Future.</span>
            </h1>

            <p class="mt-5 max-w-xl text-base leading-relaxed text-stone-100 lg:text-lg">
                Practical guidance to help you build confidence, improve communication and develop the skills you need for personal and professional growth. Mr. Anand Vinod Dhumal helps students, professionals and business owners connect their goals with clear actions — while giving health, family and personal values their rightful place.
            </p>

            <div class="mt-8 flex flex-row flex-wrap items-center gap-3">
                <button type="button" class="js-open-booking-modal btn-gold">Book a Session</button>
                <a href="{{ route('services') }}" class="inline-flex cursor-pointer items-center justify-center rounded-md border border-gold-200/60 bg-white/5 px-6 py-3 text-sm font-semibold text-gold-50 backdrop-blur-sm transition hover:-translate-y-0.5 hover:border-gold-100 hover:bg-gold-500/20">
                    Explore Programs
                </a>
            </div>

            <ul class="mt-8 grid grid-cols-3 gap-3 text-sm text-stone-100" aria-label="Who we help">
                @foreach (['Students & young people', 'Working professionals', 'Business owners & teams'] as $highlight)
                    <li class="flex items-center gap-2 rounded-lg border border-white/15 bg-ink/30 px-3 py-2 backdrop-blur-sm">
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
            ['100+', 'People helped to learn'],
            ['6', 'Practical growth programs'],
            ['2009+', 'Years in health & wellness'],
            ['1', 'Village-rooted foundation'],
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
            “Make progress with purpose — growth begins with understanding your present situation and knowing what you want to improve.”
        </p>
        <p class="mt-2 text-sm uppercase tracking-[0.22em] text-gold-200">Mr. Anand Vinod Dhumal</p>
    </div>
</section>

{{-- Who it's for --}}
<section class="section-pad relative overflow-hidden" aria-labelledby="audience-heading">
    <div class="container-site relative">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow">Who can benefit?</p>
            <h2 id="audience-heading" class="section-title">Learning that fits <span class="text-gradient-gold">real life</span></h2>
            <p class="section-subtitle mx-auto">Whether you are studying, working or building a business — Mr. Anand helps you connect goals with clear next steps.</p>
        </div>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['Students and Young People', 'Develop self-belief, improve learning habits and build communication skills for education and future work.', asset('images/static/writing.jpg')],
                ['Working Professionals', 'Present ideas clearly, strengthen professional skills and prepare to handle new responsibilities.', asset('images/static/collaboration.jpg')],
                ['Business Owners and Teams', 'Understand customers, improve teamwork and create clear processes that support business growth.', asset('images/static/meeting.jpg')],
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
            <p class="eyebrow">Programs</p>
            <h2 id="programs-heading" class="section-title">Practical skills for <span class="text-gradient-gold">personal and professional</span> growth</h2>
            <p class="section-subtitle mx-auto">
                Guided learning and practical exercises to help you find your next step — and move towards it with greater clarity.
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
                <p class="text-[10px] font-semibold uppercase tracking-wider text-gold-600">Based in</p>
                <p class="font-display text-lg text-ink">Pune</p>
            </div>
        </div>
        <div>
            <p class="eyebrow">About Anand</p>
            <h2 id="about-heading" class="section-title">Experience that connects <span class="text-gradient-gold">learning with everyday life</span></h2>
            <p class="mt-4 leading-relaxed text-ink-soft">
                Mr. Anand Vinod Dhumal is a certified mentor, professional mind trainer, author and life, health and wellness coach. His approach draws on experience in hospital administration, sales, marketing and community learning — with a warm focus on what people can use in daily life.
            </p>
            <div class="mt-6 grid gap-3 sm:grid-cols-3">
                @foreach ([
                    ['Clarity', 'Know where you are and what to improve next.'],
                    ['Support', 'Guided learning that walks with you.'],
                    ['Action', 'Skills you can use at home, work, and in business.'],
                ] as [$title, $text])
                    <div class="rounded-xl border border-gold-100 bg-gradient-to-b from-gold-50 to-white p-4">
                        <h3 class="font-display text-lg text-gold-800">{{ $title }}</h3>
                        <p class="mt-1 text-sm leading-relaxed text-ink-soft">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
            <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                <a href="{{ route('about') }}" class="btn-gold w-full sm:w-auto">About Anand</a>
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
            <p class="eyebrow">Make progress with purpose</p>
            <h2 id="why-heading" class="section-title">Growth that feels <span class="text-gradient-gold">personal and practical</span></h2>
            <p class="mt-4 leading-relaxed text-ink-soft">
                You may want to express your ideas confidently, prepare for greater responsibility or build a more capable team. Through guided learning and practical exercises, Mr. Anand helps you identify your next step and work towards it with greater clarity.
            </p>
            <div class="mt-5 rounded-2xl border border-gold-200 bg-white/90 p-4 shadow-sm">
                <p class="text-sm leading-relaxed text-ink-soft">Warm, skill-based learning for students, professionals and business owners — rooted in real life experience from Wafgaon, Peth and beyond.</p>
            </div>
            <a href="{{ route('contact') }}" class="btn-dark mt-6 w-full sm:w-auto">Enquire About a Program</a>
        </div>
        <div class="grid gap-3 sm:grid-cols-2">
            @foreach ([
                ['Self-Belief', 'Question limiting beliefs and recognise your strengths.'],
                ['Communication', 'Speak clearly in meetings and everyday conversations.'],
                ['Youth Growth', 'Learning habits and choices that support the future.'],
                ['Sales Skills', 'Understand needs and build trust through clear service.'],
                ['Leadership', 'Clear goals, ownership, and useful feedback.'],
                ['Life Balance', 'Routines that protect health and relationships.'],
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
            <p class="eyebrow">Participant experiences</p>
            <h2 id="testimonials-heading" class="section-title">What people <span class="text-gradient-gold">say</span></h2>
            <p class="section-subtitle mx-auto">Feedback from people who have taken part in Mr. Anand Dhumal’s training programmes and learning activities.</p>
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
                <p class="eyebrow">Blog</p>
                <h2 id="insights-heading" class="section-title">Practical ideas for <span class="text-gradient-gold">everyday growth</span></h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-soft sm:text-base">
                    Simple insights on confidence, communication, leadership, learning and building a balanced working life.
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
                                · {{ \App\Support\AppDateTime::date($blog->published_at) }}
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
                <h2 id="gallery-heading" class="section-title">Learning in <span class="text-gradient-gold">action</span></h2>
                <p class="mt-2 max-w-xl text-sm text-ink-soft sm:text-base">Moments from training programmes, community activities and Mr. Anand Dhumal’s professional journey.</p>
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
            <h2 class="font-display text-3xl text-white sm:text-4xl">Take a clear step towards <span class="bg-gradient-to-r from-gold-200 to-gold-400 bg-clip-text text-transparent">your goals</span></h2>
            <p class="mt-3 text-stone-300">Build useful skills, strengthen your confidence and bring greater purpose to the way you work and live.</p>
        </div>
        <button type="button" class="js-open-booking-modal btn-gold w-full shrink-0 sm:w-auto">Book a Session</button>
    </div>
</section>
@endsection
