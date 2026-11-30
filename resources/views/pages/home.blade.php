@extends('layouts.app')

@section('title', 'Home')
@section('meta_description', 'Mind Training for Leadership Excellence — corporate mind wellness programs for focus, productivity, and sustainable high performance.')

@section('content')
{{-- Hero: dark professional panel like coaching sites --}}
<section class="hero-panel relative overflow-hidden">
    <div class="pointer-events-none absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 85% 20%, rgba(176,141,34,0.45), transparent 40%), radial-gradient(circle at 10% 80%, rgba(196,160,53,0.2), transparent 35%);"></div>
    <div class="container-site relative grid items-center gap-10 py-16 lg:grid-cols-2 lg:py-22 lg:gap-12" style="padding-top: 4.5rem; padding-bottom: 4.5rem;">
        <div>
            <p class="mb-4 text-xs font-semibold uppercase tracking-[0.22em] text-gold-300">Corporate Mind Wellness</p>
            <h1 class="font-display text-4xl leading-tight text-white sm:text-5xl">
                Mind Training for Leadership Excellence
            </h1>
            <p class="mt-5 max-w-xl text-base leading-relaxed text-stone-300 sm:text-lg">
                A practical system to train focus, emotional balance, and decision clarity — for professionals and teams who want sustainable high performance.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('contact') }}" class="btn-gold">Book 1 to 1 Session</a>
                <a href="{{ route('services') }}" class="inline-flex items-center justify-center rounded-md border border-white/30 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Explore Programs</a>
            </div>
            <div class="mt-8 flex flex-wrap gap-6 text-sm text-stone-400">
                <span>Evidence-informed methods</span>
                <span class="hidden sm:inline">·</span>
                <span>Corporate & 1-to-1 formats</span>
                <span class="hidden sm:inline">·</span>
                <span>Results-focused coaching</span>
            </div>
        </div>
        <div class="relative">
            <div class="overflow-hidden rounded-2xl border border-white/10 shadow-2xl">
                <img
                    src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=900&q=80"
                    alt="Professional practicing mindful leadership"
                    class="aspect-[4/5] w-full object-cover sm:aspect-[5/4] lg:aspect-[4/5]"
                >
            </div>
            <div class="absolute -bottom-5 left-5 right-5 rounded-xl border border-gold-200/20 bg-white p-4 shadow-xl sm:left-auto sm:right-6 sm:w-64">
                <p class="text-xs font-semibold uppercase tracking-wider text-gold-600">Next step</p>
                <p class="mt-1 font-display text-lg text-ink">Start with a discovery call</p>
                <a href="{{ route('contact') }}" class="mt-2 inline-block text-sm font-semibold text-gold-700 hover:text-gold-800">Talk to our team →</a>
            </div>
        </div>
    </div>
</section>

{{-- Stats --}}
<section class="stat-strip">
    <div class="container-site grid grid-cols-2 gap-6 py-10 lg:grid-cols-4">
        @foreach ([
            ['500+', 'Professionals trained'],
            ['50+', 'Corporate workshops'],
            ['10+', 'Years of facilitation'],
            ['4.9★', 'Average client rating'],
        ] as [$num, $label])
            <div class="text-center lg:text-left">
                <p class="font-display text-3xl text-ink sm:text-4xl">{{ $num }}</p>
                <p class="mt-1 text-sm text-ink-soft">{{ $label }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Transformation paths / programs --}}
<section class="section-pad bg-white">
    <div class="container-site">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow">Choose your path</p>
            <h2 class="section-title">Programs for personal & organizational growth</h2>
            <p class="section-subtitle mx-auto">Select the format that fits your goals — from one-to-one coaching to full corporate training journeys.</p>
        </div>

        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($services as $service)
                <a href="{{ route('services.show', $service) }}" class="path-card group">
                    <div class="mb-4 h-36 w-full overflow-hidden rounded-lg bg-gold-50">
                        @if ($service->image_url)
                            <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                        @else
                            <div class="flex h-full items-center justify-center text-gold-500">
                                @include('partials.lotus-icon', ['class' => 'h-10 w-10'])
                            </div>
                        @endif
                    </div>
                    <h3 class="font-display text-xl text-ink">{{ $service->title }}</h3>
                    <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-ink-soft">{{ $service->short_description }}</p>
                    <span class="mt-4 text-sm font-semibold text-gold-700">Learn more →</span>
                </a>
            @empty
                <p class="col-span-full text-center text-ink-soft">Programs will appear here once added from the admin panel.</p>
            @endforelse
        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('services') }}" class="btn-outline">View All Programs</a>
        </div>
    </div>
</section>

{{-- About / mentor style section --}}
<section class="section-pad bg-canvas">
    <div class="container-site grid items-center gap-12 lg:grid-cols-2">
        <div class="overflow-hidden rounded-2xl border border-line shadow-sm">
            <img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=900&q=80" alt="Mind Training facilitator" class="aspect-[4/5] w-full object-cover">
        </div>
        <div>
            <p class="eyebrow">About Mind Training</p>
            <h2 class="section-title">Train the mind that leads everything else</h2>
            <p class="mt-5 leading-relaxed text-ink-soft">
                For years we have helped professionals, founders, and leadership teams master focus, reframe stress, and build habits that support clarity under pressure. Our approach is practical, structured, and built for real workplaces.
            </p>
            <div class="mt-8 space-y-5">
                @foreach ([
                    ['Clarity', 'Declutter thinking so priorities and decisions become transparent.'],
                    ['Support', 'Guided practice with facilitators who stay with you through the journey.'],
                    ['Results', 'Not concepts alone — tools that translate into measurable day-to-day change.'],
                ] as [$title, $text])
                    <div class="flex gap-4 border-l-2 border-gold-500 pl-4">
                        <div>
                            <h3 class="font-display text-lg text-ink">{{ $title }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-ink-soft">{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('about') }}" class="btn-gold">About Us</a>
                <a href="{{ route('mission-vision') }}" class="btn-outline">Mission & Vision</a>
            </div>
        </div>
    </div>
</section>

{{-- Why choose --}}
<section class="section-pad bg-white">
    <div class="container-site grid gap-10 lg:grid-cols-2 lg:gap-16">
        <div>
            <p class="eyebrow">Why Mind Training</p>
            <h2 class="section-title">Built for people who want real transformation</h2>
            <p class="mt-5 leading-relaxed text-ink-soft">
                Excellence is a practice. Our programs combine mindfulness, cognitive tools, and leadership habits so change is not temporary motivation — it becomes how you work and lead.
            </p>
            <a href="{{ route('contact') }}" class="btn-dark mt-8">Talk to Our Team</a>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ([
                ['Better Focus', 'Protect attention and execute with depth.'],
                ['Higher Productivity', 'Prioritize clearly without burnout.'],
                ['Stronger Teams', 'Communicate with presence and trust.'],
                ['Emotional Balance', 'Stay steady under pressure.'],
                ['Leadership Growth', 'Lead with calm authority.'],
                ['Sustainable Habits', 'Practices that fit real work life.'],
            ] as [$title, $text])
                <div class="rounded-xl border border-line bg-canvas p-5">
                    <h3 class="font-display text-lg text-ink">{{ $title }}</h3>
                    <p class="mt-2 text-sm text-ink-soft">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Testimonials --}}
<section class="section-pad bg-canvas">
    <div class="container-site">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow">Testimonials</p>
            <h2 class="section-title">Direct from participants</h2>
        </div>
        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            @forelse ($testimonials as $testimonial)
                <article class="card-soft flex h-full flex-col p-7">
                    <p class="flex-1 text-[15px] leading-relaxed text-ink-soft">“{{ $testimonial->quote }}”</p>
                    <div class="mt-6 border-t border-line pt-5">
                        <p class="font-semibold text-ink">{{ $testimonial->name }}</p>
                        <p class="mt-0.5 text-sm text-gold-700">
                            {{ collect([$testimonial->role, $testimonial->company])->filter()->implode(' · ') }}
                        </p>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-center text-ink-soft">Testimonials will appear here once published.</p>
            @endforelse
        </div>
        <div class="mt-10 text-center">
            <a href="{{ route('testimonials') }}" class="btn-outline">Read More Stories</a>
        </div>
    </div>
</section>

{{-- Insights --}}
<section class="section-pad bg-white">
    <div class="container-site">
        <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="eyebrow">Insights</p>
                <h2 class="section-title">From the blog</h2>
            </div>
            <a href="{{ route('blogs') }}" class="text-sm font-semibold text-gold-700 hover:text-gold-800">View all articles →</a>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @forelse ($blogs as $blog)
                <a href="{{ route('blogs.show', $blog) }}" class="card-soft overflow-hidden">
                    <div class="aspect-[16/10] bg-gold-50">
                        @if ($blog->image_url)
                            <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="h-full w-full object-cover">
                        @endif
                    </div>
                    <div class="p-5">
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

{{-- Gallery strip --}}
<section class="section-pad bg-canvas">
    <div class="container-site">
        <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <p class="eyebrow">Gallery</p>
                <h2 class="section-title">Moments from our programs</h2>
            </div>
            <a href="{{ route('gallery') }}" class="text-sm font-semibold text-gold-700 hover:text-gold-800">View gallery →</a>
        </div>
        <div class="mt-10 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($galleryItems as $item)
                <figure class="overflow-hidden rounded-xl border border-line">
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="aspect-[4/3] w-full object-cover">
                </figure>
            @empty
                <p class="col-span-full text-ink-soft">Gallery images will appear here once uploaded.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- CTA band --}}
<section class="bg-ink">
    <div class="container-site flex flex-col items-start justify-between gap-6 py-14 sm:flex-row sm:items-center">
        <div>
            <h2 class="font-display text-3xl text-white sm:text-4xl">Ready to train your mind?</h2>
            <p class="mt-2 max-w-xl text-stone-400">Book a discovery session and find the right program for you or your organization.</p>
        </div>
        <a href="{{ route('contact') }}" class="btn-gold shrink-0">Book a Session</a>
    </div>
</section>
@endsection
