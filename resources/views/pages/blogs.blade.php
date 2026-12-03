@extends('layouts.app')

@section('title', 'Blog')
@section('meta_description', 'Practical ideas for everyday growth — confidence, communication, leadership, learning, and balanced working life.')

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'Blog',
    'title' => 'Practical Ideas for Everyday Growth',
    'subtitle' => 'Read simple insights on confidence, communication, leadership, learning and building a balanced working life.',
    'image' => asset('images/static/blog-banner.jpg'),
    'imageAlt' => 'Blog insights by Anand Vinod Dhumal',
    'objectPosition' => 'object-[65%_center]',
])

{{-- Intro section --}}
<section class="section-pad relative overflow-hidden bg-gradient-to-b from-gold-50/80 to-white">
    <div class="pointer-events-none absolute right-0 top-10 h-48 w-48 rounded-full bg-gold-200/40 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative">
        <div class="mx-auto max-w-2xl text-center">
            <p class="eyebrow">Learn with us</p>
            <h2 class="section-title">Ideas that sharpen <span class="text-gradient-gold">focus &amp; leadership</span></h2>
            <p class="section-subtitle mx-auto">Short, practical reads on mindfulness, emotional balance, and high-performance habits for modern professionals.</p>
        </div>
        <div class="mt-7 grid gap-4 sm:grid-cols-3">
            @foreach ([
                ['Focus', 'Protect attention in a distracted workday.'],
                ['Balance', 'Stay steady when pressure rises.'],
                ['Growth', 'Turn insight into daily leadership habits.'],
            ] as [$title, $text])
                <article class="rounded-2xl border border-gold-100 bg-white p-5 text-center shadow-sm">
                    <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-gold-50 text-gold-600">
                        @include('partials.lotus-icon', ['class' => 'h-4 w-4'])
                    </div>
                    <h3 class="font-display text-lg text-gold-800">{{ $title }}</h3>
                    <p class="mt-2 text-sm text-ink-soft">{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Blog grid --}}
<section class="section-pad relative overflow-hidden bg-white/80" aria-labelledby="articles-heading">
    <div class="container-site mb-6 max-w-2xl text-center">
        <p class="eyebrow">Latest writing</p>
        <h2 id="articles-heading" class="section-title">Browse our <span class="text-gradient-gold">articles</span></h2>
    </div>
    <div class="container-site grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($blogs as $blog)
            <a href="{{ route('blogs.show', $blog) }}" class="blog-card group">
                <div class="relative aspect-[16/10] overflow-hidden bg-gold-100">
                    @if ($blog->image_url)
                        <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.05]" loading="lazy">
                    @else
                        <div class="flex h-full items-center justify-center text-gold-500">
                            @include('partials.lotus-icon', ['class' => 'h-10 w-10'])
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-ink/35 via-transparent to-transparent"></div>
                    <span class="absolute left-3 top-3 rounded-full bg-white/95 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-gold-700 shadow-sm">
                        {{ $blog->category ?? 'Mindfulness' }}
                    </span>
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <p class="text-xs font-medium text-gold-600">
                        @if ($blog->published_at)
                            {{ \App\Support\AppDateTime::date($blog->published_at) }}
                        @else
                            Insight
                        @endif
                    </p>
                    <h2 class="mt-2 font-display text-xl text-ink transition group-hover:text-gold-800">{{ $blog->title }}</h2>
                    <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-ink-soft">{{ $blog->excerpt }}</p>
                    <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-gold-700 transition group-hover:gap-2">
                        Read article <span aria-hidden="true">→</span>
                    </span>
                </div>
            </a>
        @empty
            <p class="text-ink-soft md:col-span-2 lg:col-span-3">No blog posts published yet.</p>
        @endforelse
    </div>
    <div class="container-site mt-10">{{ $blogs->links() }}</div>
</section>

{{-- Bottom CTA section --}}
<section class="section-pad relative overflow-hidden bg-gold-50/70">
    <div class="pointer-events-none absolute -left-8 bottom-0 h-40 w-40 rounded-full bg-gold-200/50 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative grid items-center gap-8 lg:grid-cols-2">
        <div>
            <p class="eyebrow">Stay inspired</p>
            <h2 class="section-title">Want guidance tailored to <span class="text-gradient-gold">your goals</span>?</h2>
            <p class="mt-4 leading-relaxed text-ink-soft">Articles are a start. Book a session if you want facilitated practice for yourself or your team.</p>
        </div>
        @include('partials.discovery-cta', [
            'showContact' => false,
            'text' => 'We’ll help you pick the right program based on where you want to grow.',
            'class' => 'w-full max-w-none',
        ])
    </div>
</section>
@endsection
