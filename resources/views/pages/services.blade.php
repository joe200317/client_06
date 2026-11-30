@extends('layouts.app')

@section('title', 'Programs')
@section('meta_description', 'Explore Mind Training programs including 1-to-1 coaching, corporate training, productivity, and emotional wellness.')

@section('content')
@include('partials.page-hero', [
    'title' => 'Our Programs',
    'subtitle' => 'Structured mind training for individuals, teams, and organizations seeking clarity, resilience, and performance.',
])

<section class="section-pad bg-white">
    <div class="container-site grid gap-6 md:grid-cols-2">
        @forelse ($services as $service)
            <article class="card-soft overflow-hidden">
                <div class="aspect-[16/9] bg-gold-50">
                    @if ($service->image_url)
                        <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="h-full w-full object-cover">
                    @endif
                </div>
                <div class="p-7">
                    <h2 class="font-display text-2xl text-ink">{{ $service->title }}</h2>
                    <p class="mt-3 text-ink-soft">{{ $service->short_description }}</p>
                    <a href="{{ route('services.show', $service) }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-gold-700 hover:text-gold-800">
                        Learn more →
                    </a>
                </div>
            </article>
        @empty
            <p class="text-ink-soft md:col-span-2">No programs available yet. Please check back soon.</p>
        @endforelse
    </div>
</section>
@endsection
