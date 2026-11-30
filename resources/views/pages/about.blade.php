@extends('layouts.app')

@section('title', 'About Us')
@section('meta_description', 'Learn about Mind Training — our story, approach, and commitment to corporate mind wellness and leadership excellence.')

@section('content')
@include('partials.page-hero', [
    'title' => 'About Mind Training',
    'subtitle' => 'We help leaders and teams build calm, clarity, and excellence through structured mind training.',
])

<section class="section-pad bg-white">
    <div class="container-site grid items-center gap-12 lg:grid-cols-2">
        <div class="overflow-hidden rounded-2xl border border-line">
            <img src="https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=900&q=80" alt="Mindful practice" class="aspect-[4/5] w-full object-cover">
        </div>
        <div>
            <p class="eyebrow">Our story</p>
            <h2 class="section-title">A calm mind is the foundation of great leadership</h2>
            <p class="mt-5 leading-relaxed text-ink-soft">
                Mind Training was founded on a simple belief: high performance and inner peace can grow together. In today’s workplaces, leaders need more than strategy — they need mental clarity, emotional balance, and presence.
            </p>
            <p class="mt-4 leading-relaxed text-ink-soft">
                Our programs combine evidence-informed mindfulness with practical tools for focus, communication, stress mastery, and sustainable growth — designed for real work life.
            </p>
            <div class="mt-8 grid grid-cols-2 gap-4">
                @foreach ([
                    ['10+', 'Years of facilitation'],
                    ['500+', 'Professionals trained'],
                    ['50+', 'Corporate workshops'],
                    ['1:1', 'Personalized coaching'],
                ] as [$stat, $label])
                    <div class="rounded-xl border border-line bg-canvas p-4">
                        <p class="font-display text-2xl text-ink">{{ $stat }}</p>
                        <p class="mt-1 text-sm text-ink-soft">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="section-pad bg-canvas">
    <div class="container-site">
        <div class="mx-auto mb-12 max-w-2xl text-center">
            <p class="eyebrow">Our approach</p>
            <h2 class="section-title">How transformation happens</h2>
        </div>
        <div class="grid gap-6 md:grid-cols-3">
            @foreach ([
                ['Clarity', 'Notice patterns of attention, stress, and decision-making with honesty.'],
                ['Support', 'Practice with guidance so change is consistent, not left to willpower alone.'],
                ['Results', 'Connect mind training to meetings, deadlines, conflict, and leadership moments.'],
            ] as [$title, $text])
                <article class="card-soft p-7">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-full bg-gold-50 text-gold-600">
                        @include('partials.lotus-icon', ['class' => 'h-5 w-5'])
                    </div>
                    <h3 class="font-display text-xl text-ink">{{ $title }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-ink-soft">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section-pad bg-white">
    <div class="container-site grid gap-8 lg:grid-cols-2">
        <article class="rounded-2xl border border-line bg-canvas p-8 sm:p-10">
            <p class="eyebrow">Who we serve</p>
            <h2 class="font-display text-3xl text-ink">Built for people who lead</h2>
            <ul class="mt-6 space-y-3 text-ink-soft">
                <li class="flex gap-3"><span class="text-gold-600">—</span> Founders navigating growth pressure</li>
                <li class="flex gap-3"><span class="text-gold-600">—</span> Corporate leaders seeking clarity and presence</li>
                <li class="flex gap-3"><span class="text-gold-600">—</span> Teams that want stronger trust and focus</li>
                <li class="flex gap-3"><span class="text-gold-600">—</span> Professionals ready for sustainable performance</li>
            </ul>
        </article>
        <article class="overflow-hidden rounded-2xl border border-line">
            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1000&q=80" alt="Corporate workshop" class="h-full min-h-64 w-full object-cover">
        </article>
    </div>
</section>

<section class="bg-ink">
    <div class="container-site flex flex-col items-start justify-between gap-6 py-14 sm:flex-row sm:items-center">
        <div>
            <h2 class="font-display text-3xl text-white">Ready to begin?</h2>
            <p class="mt-2 text-stone-400">Explore programs or book a discovery session with our team.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('contact') }}" class="btn-gold">Book a Session</a>
            <a href="{{ route('services') }}" class="inline-flex items-center justify-center rounded-md border border-white/25 px-6 py-3 text-sm font-semibold text-white hover:bg-white/10">View Programs</a>
        </div>
    </div>
</section>
@endsection
