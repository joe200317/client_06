@extends('layouts.app')

@section('title', 'Mission & Vision')
@section('meta_description', 'Our mission and vision for corporate mind wellness, leadership excellence, and sustainable personal growth.')

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'Purpose',
    'title' => 'Mission & Vision',
    'subtitle' => 'A trained mind is the foundation of exceptional leadership and meaningful living.',
    'image' => asset('images/static/mission-vision-banner.jpg'),
    'imageAlt' => 'Golden compass and mountain path representing mission and vision',
    'objectPosition' => 'object-[72%_center]',
])

<section class="section-pad bg-white">
    <div class="container-site grid gap-6 lg:grid-cols-2">
        <article class="card-soft p-8 sm:p-10">
            <p class="eyebrow">Our Mission</p>
            <h2 class="font-display text-3xl text-ink">Empower every mind to lead with clarity</h2>
            <p class="mt-5 leading-relaxed text-ink-soft">
                Equip professionals and organizations with practical mind training tools that improve focus, emotional balance, decision quality, and human connection at work.
            </p>
            <ul class="mt-8 space-y-3 text-ink-soft">
                <li class="flex gap-3"><span class="text-gold-600">—</span> Deliver evidence-informed, accessible training</li>
                <li class="flex gap-3"><span class="text-gold-600">—</span> Build habits that sustain high performance</li>
                <li class="flex gap-3"><span class="text-gold-600">—</span> Support leaders who care for people and results</li>
            </ul>
        </article>

        <article class="card-soft p-8 sm:p-10">
            <p class="eyebrow">Our Vision</p>
            <h2 class="font-display text-3xl text-ink">Calm, conscious workplaces</h2>
            <p class="mt-5 leading-relaxed text-ink-soft">
                Organizations where mental wellness is a strategic advantage — teams communicate with presence, leaders act with wisdom, and growth is ambitious and sustainable.
            </p>
            <ul class="mt-8 space-y-3 text-ink-soft">
                <li class="flex gap-3"><span class="text-gold-600">—</span> Mindfulness as a leadership standard</li>
                <li class="flex gap-3"><span class="text-gold-600">—</span> Work cultures rooted in empathy and excellence</li>
                <li class="flex gap-3"><span class="text-gold-600">—</span> Communities that grow stronger together</li>
            </ul>
        </article>
    </div>
</section>

<section class="section-pad bg-canvas">
    <div class="container-site">
        <p class="eyebrow">Core values</p>
        <h2 class="section-title">What guides our work</h2>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Clarity', 'We simplify complexity so people can act with confidence.'],
                ['Compassion', 'Growth is stronger when it honors the whole human.'],
                ['Discipline', 'Consistent practice creates lasting transformation.'],
                ['Integrity', 'We teach only what we practice and stand behind.'],
            ] as [$title, $text])
                <div class="rounded-xl border border-line bg-white p-5">
                    <h3 class="font-display text-xl text-ink">{{ $title }}</h3>
                    <p class="mt-2 text-sm text-ink-soft">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-ink">
    <div class="container-site flex flex-col items-start justify-between gap-6 py-14 sm:flex-row sm:items-center">
        <div>
            <h2 class="font-display text-3xl text-white">Ready to train your mind?</h2>
            <p class="mt-2 text-stone-400">Book a discovery session and explore which program fits your goals.</p>
        </div>
        <button type="button" class="js-open-booking-modal btn-gold shrink-0">Book a Session</button>
    </div>
</section>
@endsection
