@extends('layouts.app')

@section('title', 'Books')
@section('meta_description', 'Explore books and reading resources from Mind Training.')

@section('content')
@include('partials.page-hero', [
    'title' => 'Books',
    'subtitle' => 'Curated reads and resources to deepen your practice beyond the training room.',
])

<section class="section-pad bg-white">
    <div class="container-site grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($books as $book)
            <article class="card-soft overflow-hidden">
                <div class="aspect-[3/4] bg-gold-50">
                    @if ($book->cover_image_url)
                        <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center px-6 text-center font-display text-xl text-gold-700">{{ $book->title }}</div>
                    @endif
                </div>
                <div class="p-6">
                    <h2 class="font-display text-xl text-ink">{{ $book->title }}</h2>
                    @if ($book->author)
                        <p class="mt-1 text-sm text-gold-700">By {{ $book->author }}</p>
                    @endif
                    <p class="mt-3 line-clamp-3 text-sm text-ink-soft">{{ $book->description }}</p>
                    <div class="mt-5 flex items-center justify-between gap-3">
                        @if ($book->price)
                            <span class="font-semibold text-ink">₹{{ number_format($book->price, 0) }}</span>
                        @else
                            <span></span>
                        @endif
                        <a href="{{ route('books.show', $book) }}" class="text-sm font-semibold text-gold-700 hover:text-gold-800">View details →</a>
                    </div>
                </div>
            </article>
        @empty
            <p class="text-ink-soft sm:col-span-2 lg:col-span-3">Books will be listed here soon.</p>
        @endforelse
    </div>
</section>
@endsection
