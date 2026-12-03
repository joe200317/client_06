@extends('layouts.app')

@section('title', $blog->title.' | Mind Training Insights')
@section('meta_description', Str::limit($blog->excerpt ?: strip_tags($blog->content), 155))

@section('content')
@include('partials.page-hero', [
    'eyebrow' => $blog->category ?? 'Insight',
    'title' => $blog->title,
    'subtitle' => ($blog->category ?? 'Mindfulness').($blog->published_at ? ' · '.\App\Support\AppDateTime::date($blog->published_at) : ''),
    'image' => $blog->image_url ?? asset('images/static/blog-banner.jpg'),
    'imageAlt' => $blog->title,
])

<section class="section-pad relative overflow-hidden bg-white/80" itemscope itemtype="https://schema.org/BlogPosting">
    <meta itemprop="headline" content="{{ $blog->title }}">
    <meta itemprop="description" content="{{ $blog->excerpt }}">
    @if ($blog->published_at)
        <meta itemprop="datePublished" content="{{ $blog->published_at->toAtomString() }}">
    @endif

    <div class="container-site mb-5 flex justify-start">
        <a href="{{ route('blogs') }}" class="back-link">
            <span aria-hidden="true">←</span> Back to Blog
        </a>
    </div>

    <article class="container-site relative max-w-3xl">
        @if ($blog->image_url)
            <div class="detail-image mb-6 w-full max-w-xl">
                <img
                    src="{{ $blog->image_url }}"
                    alt="{{ $blog->title }}"
                    class="aspect-[16/10] w-full object-cover"
                    itemprop="image"
                    loading="lazy"
                >
                <div class="pointer-events-none absolute inset-0 rounded-[1.5rem] ring-1 ring-inset ring-gold-200/50" aria-hidden="true"></div>
            </div>
        @endif

        <div class="mb-4 flex flex-wrap items-center gap-2">
            <span class="rounded-full border border-gold-200 bg-gold-50 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wider text-gold-700">
                {{ $blog->category ?? 'Mindfulness' }}
            </span>
            @if ($blog->published_at)
                <span class="text-sm text-ink-soft">{{ \App\Support\AppDateTime::date($blog->published_at) }}</span>
            @endif
        </div>

        <p class="text-sm font-medium text-gold-700" itemprop="author">By {{ $blog->author }}</p>

        <div class="prose prose-stone mt-5 max-w-none text-ink-soft prose-headings:text-ink prose-p:leading-relaxed" itemprop="articleBody">
            {!! nl2br(e($blog->content)) !!}
        </div>

        <div class="mt-8 rounded-2xl border border-gold-100 bg-gradient-to-r from-gold-50 to-white p-5">
            <p class="font-display text-lg text-ink">Want to put this into practice?</p>
            <p class="mt-1 text-sm text-ink-soft">Book a session and turn insight into daily leadership habits.</p>
            <button type="button" class="js-open-booking-modal btn-gold mt-4 py-2.5">Book a Session</button>
        </div>

        @if ($related->isNotEmpty())
            <div class="mt-10 border-t border-gold-100 pt-8">
                <h3 class="font-display text-2xl text-ink">Related <span class="text-gradient-gold">insights</span></h3>
                <div class="mt-5 grid gap-4 sm:grid-cols-3">
                    @foreach ($related as $item)
                        <a href="{{ route('blogs.show', $item) }}" class="blog-card p-0">
                            <div class="p-4">
                                <h4 class="font-display text-lg text-ink">{{ $item->title }}</h4>
                                <p class="mt-2 line-clamp-3 text-sm text-ink-soft">{{ $item->excerpt }}</p>
                                <span class="mt-3 inline-flex text-sm font-semibold text-gold-700">Read →</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </article>
</section>
@endsection
