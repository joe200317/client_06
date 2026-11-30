@extends('layouts.app')

@section('title', 'Gallery')
@section('meta_description', 'Moments from Mind Training workshops, sessions, and corporate programs.')

@section('content')
@include('partials.page-hero', [
    'title' => 'Gallery',
    'subtitle' => 'A glimpse into workshops, mindfulness sessions, and leadership experiences.',
])

<section class="section-pad bg-white">
    <div class="container-site grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($galleryItems as $item)
            <figure class="overflow-hidden rounded-xl border border-line bg-white">
                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="aspect-[4/3] w-full object-cover">
                <figcaption class="p-4">
                    <p class="font-display text-lg text-ink">{{ $item->title }}</p>
                    @if ($item->caption)
                        <p class="mt-1 text-sm text-ink-soft">{{ $item->caption }}</p>
                    @endif
                </figcaption>
            </figure>
        @empty
            <p class="text-ink-soft sm:col-span-2 lg:col-span-3">Gallery images will appear here once uploaded.</p>
        @endforelse
    </div>
</section>
@endsection
