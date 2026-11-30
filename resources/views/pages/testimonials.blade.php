@extends('layouts.app')

@section('title', 'Testimonials')
@section('meta_description', 'Hear from professionals and leaders who transformed their focus, resilience, and performance with Mind Training.')

@section('content')
@include('partials.page-hero', [
    'title' => 'Testimonials',
    'subtitle' => 'Direct feedback from professionals who chose clarity over chaos and presence over pressure.',
])

<section class="section-pad bg-white">
    <div class="container-site grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($testimonials as $testimonial)
            <article class="card-soft flex h-full flex-col p-7">
                <div class="mb-3 flex gap-0.5 text-gold-500">
                    @for ($i = 0; $i < ($testimonial->rating ?? 5); $i++)
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <p class="flex-1 text-[15px] leading-relaxed text-ink-soft">“{{ $testimonial->quote }}”</p>
                <div class="mt-6 flex items-center gap-3 border-t border-line pt-5">
                    @if ($testimonial->image_url)
                        <img src="{{ $testimonial->image_url }}" alt="{{ $testimonial->name }}" class="h-11 w-11 rounded-full object-cover">
                    @else
                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-gold-50 font-semibold text-gold-700">
                            {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <p class="font-semibold text-ink">{{ $testimonial->name }}</p>
                        <p class="text-sm text-gold-700">{{ collect([$testimonial->role, $testimonial->company])->filter()->implode(' · ') }}</p>
                    </div>
                </div>
            </article>
        @empty
            <p class="text-ink-soft md:col-span-2 lg:col-span-3">Testimonials will be published soon.</p>
        @endforelse
    </div>
</section>
@endsection
