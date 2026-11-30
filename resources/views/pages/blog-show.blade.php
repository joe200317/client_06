@extends('layouts.app')

@section('title', $blog->title)
@section('meta_description', $blog->excerpt)

@section('content')
@include('partials.page-hero', [
    'title' => $blog->title,
    'subtitle' => ($blog->category ?? 'Mindfulness').($blog->published_at ? ' · '.$blog->published_at->format('d M Y') : ''),
])

<section class="section-pad">
    <div class="container-site max-w-4xl">
        @if ($blog->image_url)
            <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="mb-10 aspect-[16/9] w-full rounded-3xl object-cover shadow-lg">
        @endif

        <p class="text-sm font-medium text-gold-700">By {{ $blog->author }}</p>
        <div class="prose prose-lg mt-6 max-w-none text-ink-soft">
            {!! nl2br(e($blog->content)) !!}
        </div>

        @if ($related->isNotEmpty())
            <div class="mt-16 border-t border-gold-100 pt-12">
                <h3 class="font-display text-3xl">Related Insights</h3>
                <div class="mt-6 grid gap-5 sm:grid-cols-3">
                    @foreach ($related as $item)
                        <a href="{{ route('blogs.show', $item) }}" class="card-soft p-5">
                            <h4 class="font-display text-xl">{{ $item->title }}</h4>
                            <p class="mt-2 line-clamp-3 text-sm text-ink-soft">{{ $item->excerpt }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
