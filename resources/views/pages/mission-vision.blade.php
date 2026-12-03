@extends('layouts.app')

@section('title', 'Mission, Vision & Anandvan Foundation')
@section('meta_description', 'Mission and vision of Anand Vinod Dhumal — skill-based learning for youth across India, helping 10,000 Indians strengthen their mindset, and Anandvan Foundation, Peth.')

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'Purpose',
    'title' => 'Mission, Vision & Future Goal',
    'subtitle' => 'Practical learning that strengthens mindset, opens opportunities closer to home, and keeps family and values at the centre of growth.',
    'image' => asset('images/static/mission-vision-banner.jpg'),
    'imageAlt' => 'Mission and vision of Anand Vinod Dhumal',
    'objectPosition' => 'object-[72%_center]',
])

{{-- Mission / Vision / Future Goal --}}
<section class="section-pad bg-white">
    <div class="container-site grid gap-6 lg:grid-cols-3">
        <article class="card-soft flex h-full flex-col border-gold-100 p-7 sm:p-8">
            <p class="eyebrow">Mission</p>
            <h2 class="font-display text-2xl text-ink">Skill-based learning for the next generation</h2>
            <p class="mt-4 flex-1 leading-relaxed text-ink-soft">
                To provide skill-based learning opportunities for children and young people in schools and colleges across India.
            </p>
        </article>

        <article class="card-soft flex h-full flex-col border-gold-100 p-7 sm:p-8">
            <p class="eyebrow">Vision</p>
            <h2 class="font-display text-2xl text-ink">Stronger mindsets. Clearer futures.</h2>
            <p class="mt-4 flex-1 leading-relaxed text-ink-soft">
                To help 10,000 Indians strengthen their mindset and build a future that reflects their goals, needs and values.
            </p>
        </article>

        <article class="card-soft flex h-full flex-col border-gold-100 p-7 sm:p-8">
            <p class="eyebrow">Future goal</p>
            <h2 class="font-display text-2xl text-ink">Wellness rooted in the village</h2>
            <p class="mt-4 flex-1 leading-relaxed text-ink-soft">
                To establish a wellness and rehabilitation centre in his village within the next ten years.
            </p>
        </article>
    </div>
</section>

{{-- Why this matters --}}
<section class="section-pad bg-gradient-to-b from-gold-50/90 to-white">
    <div class="container-site grid items-center gap-10 lg:grid-cols-2">
        <div>
            <p class="eyebrow">What guides the work</p>
            <h2 class="section-title">Growth that keeps <span class="text-gradient-gold">people &amp; values</span> first</h2>
            <p class="mt-4 leading-relaxed text-ink-soft">
                Anand’s work is shaped by real life — from Wafgaon to Mumbai, from hospital administration to sales and community training. The aim is simple: help people understand where they are, what they want to improve, and take a clear next step.
            </p>
            <ul class="mt-6 space-y-3 text-ink-soft">
                <li class="flex gap-3"><span class="text-gold-600">—</span> Learning that students and young people can use in school and life</li>
                <li class="flex gap-3"><span class="text-gold-600">—</span> Skills that help professionals and teams communicate and grow</li>
                <li class="flex gap-3"><span class="text-gold-600">—</span> Progress that still makes space for health, family, and personal values</li>
            </ul>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ([
                ['Clarity', 'Know your present situation and the next useful step.'],
                ['Access', 'Bring practical training closer to villages and towns.'],
                ['Community', 'Support learning that lifts people around you.'],
                ['Balance', 'Keep health, family, and values in their rightful place.'],
            ] as [$title, $text])
                <div class="rounded-xl border border-gold-100 bg-white p-5 shadow-sm">
                    <h3 class="font-display text-lg text-gold-800">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Anandvan Foundation --}}
<section class="section-pad bg-white" id="anandvan-foundation">
    <div class="container-site grid items-center gap-10 lg:grid-cols-2">
        <div class="order-2 overflow-hidden rounded-2xl border border-gold-100 shadow-sm lg:order-1">
            <img
                src="{{ asset('images/static/team.jpg') }}"
                alt="Community learning through Anandvan Foundation, Peth"
                class="aspect-[4/3] w-full object-cover"
                loading="lazy"
            >
        </div>
        <div class="order-1 lg:order-2">
            <p class="eyebrow">Anandvan Foundation, Peth</p>
            <h2 class="section-title">Supporting learning and <span class="text-gradient-gold">community growth</span></h2>
            <p class="mt-4 leading-relaxed text-ink-soft">
                Anandvan Foundation, Peth, grew from Mr. Anand and Mrs. Anita Dhumal’s wish to make learning more accessible to people near their village.
            </p>
            <p class="mt-3 leading-relaxed text-ink-soft">
                Having travelled to other cities for training, they understood the challenges faced by those with limited opportunities nearby. Their efforts have helped more than 100 people learn through training and community activities.
            </p>
            <p class="mt-3 leading-relaxed text-ink-soft">
                The foundation supports social causes with a continued focus on reaching more people and creating useful opportunities for growth.
            </p>
            <div class="mt-6 grid grid-cols-2 gap-3">
                <div class="rounded-xl border border-gold-100 bg-gold-50/70 p-4">
                    <p class="font-display text-2xl text-gradient-gold">100+</p>
                    <p class="mt-1 text-sm text-ink-soft">People helped to learn</p>
                </div>
                <div class="rounded-xl border border-gold-100 bg-gold-50/70 p-4">
                    <p class="font-display text-2xl text-gradient-gold">Peth</p>
                    <p class="mt-1 text-sm text-ink-soft">Foundation base</p>
                </div>
            </div>
            <a href="{{ route('contact') }}" class="btn-gold mt-7">Connect With the Foundation</a>
        </div>
    </div>
</section>

{{-- Closing CTA --}}
<section class="relative overflow-hidden bg-gradient-to-r from-ink via-gold-900 to-ink">
    <div class="container-site relative flex flex-col items-start justify-between gap-6 py-14 sm:flex-row sm:items-center">
        <div class="max-w-xl">
            <h2 class="font-display text-3xl text-white">Take a clear step towards your goals</h2>
            <p class="mt-2 text-stone-300">Build useful skills, strengthen your confidence and bring greater purpose to the way you work and live.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <button type="button" class="js-open-booking-modal btn-gold">Book a Session</button>
            <a href="{{ route('services') }}" class="inline-flex items-center justify-center rounded-md border border-white/25 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Explore Programs</a>
        </div>
    </div>
</section>
@endsection
