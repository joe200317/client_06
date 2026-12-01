@extends('layouts.app')

@section('title', 'About Mind Training | Corporate Mind Wellness & Leadership')
@section('meta_description', 'Discover Mind Training — our story, facilitation approach, and commitment to corporate mind wellness, leadership clarity, emotional balance, and sustainable high performance.')

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'About Us',
    'title' => 'About Mind Training',
    'subtitle' => 'We help leaders and teams build calm, clarity, and excellence through structured corporate mind training designed for real workplaces.',
    'image' => asset('images/static/about-banner.jpg'),
    'imageAlt' => 'Golden mind learning and leadership growth illustration',
    'objectPosition' => 'object-[62%_center]',
])

{{-- Our story --}}
<section class="section-pad relative overflow-hidden bg-white/80">
    <div class="pointer-events-none absolute right-0 top-10 h-64 w-64 rounded-full bg-gold-100/70 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative grid items-center gap-8 lg:grid-cols-[0.8fr_1.2fr] lg:gap-12">
        <div class="relative mx-auto w-full max-w-[260px] sm:max-w-[300px] lg:mx-0 lg:max-w-[320px]">
            <div class="absolute -inset-2 rounded-[2rem] bg-gradient-to-br from-gold-300 via-gold-100 to-gold-500 opacity-70 blur-[1px]" aria-hidden="true"></div>
            <div class="relative overflow-hidden rounded-[1.75rem] border border-gold-200 bg-gold-50 shadow-lg shadow-gold-200/50">
                <img
                    src="{{ asset('images/static/facilitator.jpg') }}"
                    alt="Mind Training facilitator guiding a calm leadership session"
                    class="aspect-[4/5] w-full object-cover"
                    loading="lazy"
                >
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-gold-900/85 via-gold-900/30 to-transparent p-4">
                    <p class="font-display text-sm leading-snug text-gold-50 sm:text-base">High performance and inner peace can grow together.</p>
                </div>
            </div>
            <div class="absolute -bottom-3 -right-3 hidden rounded-2xl border border-gold-200 bg-white px-3 py-2 shadow-md sm:block">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-gold-600">Focus</p>
                <p class="font-display text-lg text-ink">Daily</p>
            </div>
        </div>

        <div>
            <p class="eyebrow">Our story</p>
            <h2 class="section-title">A calm mind is the foundation of <span class="text-gradient-gold">great leadership</span></h2>
            <p class="mt-4 leading-relaxed text-ink-soft">
                Mind Training was founded on a simple belief: in today’s workplaces, leaders need more than strategy — they need mental clarity, emotional balance, and presence under pressure.
            </p>
            <p class="mt-3 leading-relaxed text-ink-soft">
                Our corporate mind wellness programs combine evidence-informed mindfulness with practical tools for focus, communication, stress mastery, and sustainable growth — built for meetings, deadlines, and real leadership moments.
            </p>
            <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4">
                @foreach ([
                    ['10+', 'Years of facilitation'],
                    ['500+', 'Professionals trained'],
                    ['50+', 'Corporate workshops'],
                    ['1:1', 'Personalized coaching'],
                ] as [$stat, $label])
                    <div class="rounded-xl border border-gold-100 bg-gradient-to-br from-gold-50 to-white p-3.5 shadow-sm sm:p-4">
                        <p class="font-display text-2xl text-gradient-gold">{{ $stat }}</p>
                        <p class="mt-1 text-sm text-ink-soft">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Approach --}}
<section class="section-pad bg-gradient-to-b from-gold-50/90 to-white/80">
    <div class="container-site">
        <div class="mx-auto mb-8 max-w-2xl text-center">
            <p class="eyebrow">Our approach</p>
            <h2 class="section-title">How <span class="text-gradient-gold">transformation</span> happens</h2>
            <p class="section-subtitle mx-auto">A clear path from awareness to daily leadership habits that stick.</p>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            @foreach ([
                ['01', 'Clarity', 'Notice patterns of attention, stress, and decision-making with honesty.'],
                ['02', 'Support', 'Practice with guidance so change is consistent, not left to willpower alone.'],
                ['03', 'Results', 'Connect mind training to meetings, deadlines, conflict, and leadership moments.'],
            ] as [$step, $title, $text])
                <article class="card-soft relative overflow-hidden border-gold-100 bg-gradient-to-b from-white to-gold-50/40 p-5 sm:p-6">
                    <span class="font-display text-4xl text-gradient-gold">{{ $step }}</span>
                    <div class="mt-3 mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-gold-50 text-gold-600">
                        @include('partials.lotus-icon', ['class' => 'h-4 w-4'])
                    </div>
                    <h3 class="font-display text-xl text-ink">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- New: What guides us --}}
<section class="section-pad relative overflow-hidden bg-white/80" aria-labelledby="values-heading">
    <div class="pointer-events-none absolute -left-12 bottom-0 h-52 w-52 rounded-full bg-gold-100/70 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative">
        <div class="mx-auto mb-8 max-w-2xl text-center">
            <p class="eyebrow">What guides us</p>
            <h2 id="values-heading" class="section-title">Principles behind every <span class="text-gradient-gold">Mind Training</span> session</h2>
            <p class="section-subtitle mx-auto">Practical values that keep our facilitation grounded, human, and useful in real workplaces.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Presence', 'Show up fully — in conversations, decisions, and pressure moments.'],
                ['Practice', 'Small daily habits beat occasional inspiration every time.'],
                ['Compassion', 'Growth sticks when people feel safe to notice and adjust.'],
                ['Excellence', 'Calm focus is a performance skill, not a soft extra.'],
            ] as [$title, $text])
                <article class="rounded-2xl border border-gold-100 bg-gradient-to-br from-white via-gold-50/60 to-gold-100/40 p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-gold-300 hover:shadow-md">
                    <div class="mb-3 flex h-9 w-9 items-center justify-center rounded-full bg-white text-gold-600 ring-1 ring-gold-200">
                        @include('partials.lotus-icon', ['class' => 'h-4 w-4'])
                    </div>
                    <h3 class="font-display text-lg text-gold-800">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Who we serve --}}
<section class="section-pad bg-gold-50/60">
    <div class="container-site grid gap-6 lg:grid-cols-2 lg:gap-8">
        <article class="rounded-2xl border border-gold-200 bg-gradient-to-br from-gold-50 via-white to-gold-50/40 p-6 shadow-sm sm:p-8">
            <p class="eyebrow">Who we serve</p>
            <h2 class="font-display text-2xl text-ink sm:text-3xl">Built for people who <span class="text-gradient-gold">lead</span></h2>
            <ul class="mt-5 space-y-3 text-ink-soft">
                <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-gold-500"></span> Founders navigating growth pressure</li>
                <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-gold-500"></span> Corporate leaders seeking clarity and presence</li>
                <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-gold-500"></span> Teams that want stronger trust and focus</li>
                <li class="flex gap-3"><span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-gold-500"></span> Professionals ready for sustainable performance</li>
            </ul>
            <a href="{{ route('services') }}" class="btn-outline mt-7">Explore Programs</a>
        </article>
        <article class="relative min-h-64 overflow-hidden rounded-2xl border border-gold-200 shadow-md sm:min-h-72">
            <img src="{{ asset('images/static/workshop.jpg') }}" alt="Corporate mind wellness workshop with leadership team" class="h-full min-h-64 w-full object-cover sm:min-h-72" loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-tr from-gold-900/55 via-transparent to-gold-200/15"></div>
            <div class="absolute inset-x-0 bottom-0 p-5">
                <p class="font-display text-xl text-white">Workshops designed for real teams</p>
                <p class="mt-1 text-sm text-gold-100">Corporate sessions that translate into everyday leadership habits.</p>
            </div>
        </article>
    </div>
</section>

<section class="relative overflow-hidden bg-gradient-to-r from-ink via-gold-900 to-ink">
    <div class="pointer-events-none absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 25% 50%, rgba(212,183,106,0.35), transparent 42%);" aria-hidden="true"></div>
    <div class="container-site relative flex flex-col items-start justify-between gap-5 py-12 sm:flex-row sm:items-center sm:py-14">
        <div>
            <h2 class="font-display text-3xl text-white sm:text-4xl">Ready to begin your <span class="bg-gradient-to-r from-gold-200 to-gold-400 bg-clip-text text-transparent">mind training</span> journey?</h2>
            <p class="mt-2 max-w-xl text-stone-300">Explore programs or book a discovery session with our facilitation team.</p>
        </div>
        <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">
            <button type="button" class="js-open-booking-modal btn-gold w-full sm:w-auto">Book a Session</button>
            <a href="{{ route('services') }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md border border-white/25 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10 sm:w-auto">View Programs</a>
        </div>
    </div>
</section>
@endsection
