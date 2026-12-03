@extends('layouts.app')

@section('title', 'About Anand Vinod Dhumal')
@section('meta_description', 'Meet Mr. Anand Vinod Dhumal — certified mentor, professional mind trainer, author and life, health and wellness coach from Wafgaon, Pune.')

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'About Anand',
    'title' => 'Experience That Connects Learning With Everyday Life',
    'subtitle' => 'Mr. Anand Vinod Dhumal is a certified mentor, professional mind trainer, author and life, health and wellness coach.',
    'image' => asset('images/static/about-banner.jpg'),
    'imageAlt' => 'About Anand Vinod Dhumal',
    'objectPosition' => 'object-[62%_center]',
])

<section class="section-pad relative overflow-hidden bg-white/80">
    <div class="container-site relative grid items-center gap-8 lg:grid-cols-[0.8fr_1.2fr] lg:gap-12">
        <div class="relative mx-auto w-full max-w-[260px] sm:max-w-[300px] lg:mx-0 lg:max-w-[320px]">
            <div class="absolute -inset-2 rounded-[2rem] bg-gradient-to-br from-gold-300 via-gold-100 to-gold-500 opacity-70 blur-[1px]" aria-hidden="true"></div>
            <div class="relative overflow-hidden rounded-[1.75rem] border border-gold-200 bg-gold-50 shadow-lg shadow-gold-200/50">
                <img
                    src="{{ asset('images/static/facilitator.jpg') }}"
                    alt="Anand Vinod Dhumal"
                    class="aspect-[4/5] w-full object-cover"
                    loading="lazy"
                >
                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-gold-900/85 via-gold-900/30 to-transparent p-4">
                    <p class="font-display text-sm leading-snug text-gold-50 sm:text-base">Mind Trainer · Mentor · Author · Coach</p>
                </div>
            </div>
        </div>

        <div>
            <p class="eyebrow">His journey</p>
            <h2 class="section-title">From Wafgaon to a life of <span class="text-gradient-gold">practical teaching</span></h2>
            <div class="mt-4 space-y-3 leading-relaxed text-ink-soft">
                <p>
                    His approach draws on experience in hospital administration, sales, marketing and community learning.
                </p>
                <p>
                    Born in Wafgaon in Pune, Maharashtra, Mr. Anand grew up in a lower middle-class family as the eldest of five children. His father worked in a mill in Mumbai and his mother managed the home.
                </p>
                <p>
                    After graduation, he began working in Mumbai. He later returned to his village and started a fruit-selling business. An opportunity at a blood bank introduced him to the healthcare field, where he worked for ten years and also gained experience as a hospital Public Relations Officer.
                </p>
                <p>
                    To strengthen his knowledge, he completed a Postgraduate Diploma in Hospital Administration from Kamla Nehru Hospital, Pune. Since 2009, he has also been associated with a multinational health and wellness company in sales and marketing.
                </p>
                <p>
                    Mr. Anand and his wife, Anita, travelled to Mumbai and Pune to attend training programmes. Their experience highlighted the need for learning opportunities closer to their village. Together, they started an office offering training and established Anandvan Foundation, Peth, to support social causes.
                </p>
                <p>
                    Through these efforts, they have helped more than 100 people learn. Anand continues to work towards making practical learning accessible to more people.
                </p>
            </div>
            <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4">
                @foreach ([
                    ['100+', 'People helped to learn'],
                    ['10 yrs', 'Healthcare experience'],
                    ['2009+', 'Health & wellness work'],
                    ['Peth', 'Anandvan Foundation'],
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

<section class="section-pad bg-gradient-to-b from-gold-50/90 to-white/80">
    <div class="container-site">
        <div class="mx-auto mb-8 max-w-2xl text-center">
            <p class="eyebrow">How he helps</p>
            <h2 class="section-title">Warm guidance. <span class="text-gradient-gold">Useful skills.</span></h2>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            @foreach ([
                ['01', 'Understand', 'Start with your present situation and what you want to improve.'],
                ['02', 'Practise', 'Build confidence, communication and habits through guided exercises.'],
                ['03', 'Apply', 'Carry skills into school, work, business, family and community life.'],
            ] as [$step, $title, $text])
                <article class="card-soft relative overflow-hidden border-gold-100 bg-gradient-to-b from-white to-gold-50/40 p-5 sm:p-6">
                    <span class="font-display text-4xl text-gradient-gold">{{ $step }}</span>
                    <h3 class="mt-2 font-display text-xl text-ink">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-ink">
    <div class="container-site flex flex-col items-start justify-between gap-6 py-14 sm:flex-row sm:items-center">
        <div>
            <h2 class="font-display text-3xl text-white">Take a clear step towards your goals</h2>
            <p class="mt-2 text-stone-400">Build useful skills, strengthen your confidence and bring greater purpose to the way you work and live.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <button type="button" class="js-open-booking-modal btn-gold">Book a Session</button>
            <a href="{{ route('services') }}" class="inline-flex items-center justify-center rounded-md border border-white/25 px-6 py-3 text-sm font-semibold text-white hover:bg-white/10">Explore Programs</a>
        </div>
    </div>
</section>
@endsection
