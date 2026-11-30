@extends('layouts.app')

@section('title', $book->title)
@section('meta_description', Str::limit($book->description, 150))

@section('content')
@include('partials.page-hero', [
    'title' => $book->title,
    'subtitle' => $book->author ? 'By '.$book->author : null,
])

<section class="section-pad">
    <div class="container-site grid gap-12 lg:grid-cols-[0.85fr_1.15fr]">
        <div class="overflow-hidden rounded-3xl bg-gold-100 shadow-lg">
            @if ($book->cover_image_url)
                <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" class="aspect-[3/4] w-full object-cover">
            @endif
        </div>
        <div>
            <div class="prose prose-lg max-w-none text-ink-soft">
                {!! nl2br(e($book->description)) !!}
            </div>
            <div class="mt-8 flex flex-wrap items-center gap-4">
                @if ($book->price)
                    <p class="font-display text-3xl text-ink">₹{{ number_format($book->price, 0) }}</p>
                @endif
                @if ($book->purchase_url)
                    <a href="{{ $book->purchase_url }}" target="_blank" rel="noopener" class="btn-gold">Get This Book</a>
                @endif
                <a href="{{ route('contact') }}" class="btn-outline">Ask About Bulk Orders</a>
            </div>
        </div>
    </div>
</section>
@endsection
