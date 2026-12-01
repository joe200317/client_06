@extends('layouts.app')

@section('title', $book->title.' | Mind Training Books')
@section('meta_description', Str::limit(strip_tags($book->description), 155))

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'Book',
    'title' => $book->title,
    'subtitle' => $book->author ? 'By '.$book->author : null,
    'image' => $book->cover_image_url ?? asset('images/static/books-banner.jpg'),
    'imageAlt' => $book->title.' cover',
])

<section class="section-pad relative overflow-hidden bg-white/80">
    <div class="container-site mb-5 flex justify-start">
        <a href="{{ route('books') }}" class="back-link">
            <span aria-hidden="true">←</span> Back to Books
        </a>
    </div>

    <div class="container-site relative grid items-start gap-8 lg:grid-cols-[0.7fr_1.3fr] lg:gap-10">
        <div class="detail-image mx-auto w-full max-w-[220px] sm:max-w-[240px] lg:mx-0">
            @if ($book->cover_image_url)
                <img
                    src="{{ $book->cover_image_url }}"
                    alt="{{ $book->title }} book cover"
                    class="aspect-[3/4] w-full object-cover"
                    loading="lazy"
                >
            @else
                <div class="flex aspect-[3/4] items-center justify-center bg-gold-100 px-4 text-center font-display text-lg text-gold-700">
                    {{ $book->title }}
                </div>
            @endif
            <div class="pointer-events-none absolute inset-0 rounded-[1.5rem] ring-1 ring-inset ring-gold-200/60" aria-hidden="true"></div>
        </div>

        <article>
            <p class="eyebrow">About this book</p>
            <h2 class="section-title">Deepen your <span class="text-gradient-gold">practice</span></h2>
            <div class="prose prose-stone mt-4 max-w-none text-ink-soft prose-p:leading-relaxed">
                {!! nl2br(e($book->description)) !!}
            </div>

            <div class="mt-7 flex flex-wrap items-center gap-3 rounded-2xl border border-gold-100 bg-gradient-to-r from-gold-50 to-white p-4">
                @if ($book->price)
                    <p class="font-display text-2xl text-ink sm:text-3xl">₹{{ number_format($book->price, 0) }}</p>
                @endif
                @if ($book->purchase_url)
                    <a href="{{ $book->purchase_url }}" target="_blank" rel="noopener noreferrer" class="btn-gold py-2.5">Get This Book</a>
                @endif
                <a href="{{ route('contact') }}" class="btn-outline py-2.5">Ask About Bulk Orders</a>
            </div>
        </article>
    </div>
</section>
@endsection
