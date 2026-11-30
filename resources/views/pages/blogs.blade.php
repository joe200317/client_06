@extends('layouts.app')

@section('title', 'Blog')
@section('meta_description', 'Insights for a balanced mind — articles on leadership, focus, emotional wellness, and mindful productivity.')

@section('content')
@include('partials.page-hero', [
    'title' => 'Insights & Articles',
    'subtitle' => 'Practical ideas to help you lead with clarity and calm.',
])

<section class="section-pad bg-white">
    <div class="container-site grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($blogs as $blog)
            <a href="{{ route('blogs.show', $blog) }}" class="card-soft overflow-hidden">
                <div class="aspect-[16/10] bg-gold-50">
                    @if ($blog->image_url)
                        <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="h-full w-full object-cover">
                    @endif
                </div>
                <div class="p-6">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gold-600">
                        {{ $blog->category ?? 'Mindfulness' }}
                        @if ($blog->published_at)
                            · {{ $blog->published_at->format('d M Y') }}
                        @endif
                    </p>
                    <h2 class="mt-2 font-display text-xl text-ink">{{ $blog->title }}</h2>
                    <p class="mt-3 line-clamp-3 text-sm text-ink-soft">{{ $blog->excerpt }}</p>
                </div>
            </a>
        @empty
            <p class="text-ink-soft md:col-span-2 lg:col-span-3">No blog posts published yet.</p>
        @endforelse
    </div>
    <div class="container-site mt-10">{{ $blogs->links() }}</div>
</section>
@endsection
