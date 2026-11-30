@extends('layouts.app')

@section('title', $service->title)
@section('meta_description', $service->short_description)

@section('content')
@include('partials.page-hero', [
    'title' => $service->title,
    'subtitle' => $service->short_description,
])

<section class="section-pad bg-white">
    <div class="container-site grid gap-12 lg:grid-cols-[1.2fr_0.8fr]">
        <article>
            @if ($service->image_url)
                <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="mb-8 aspect-[16/9] w-full rounded-xl border border-line object-cover">
            @endif
            <div class="prose prose-lg max-w-none text-ink-soft">
                {!! nl2br(e($service->description)) !!}
            </div>
            <a href="{{ route('contact') }}" class="btn-gold mt-10">Book This Program</a>
        </article>

        <aside class="space-y-6">
            <div class="rounded-xl border border-line bg-canvas p-6">
                <h3 class="font-display text-2xl text-ink">Ready to begin?</h3>
                <p class="mt-3 text-sm text-ink-soft">Tell us about your goals and we will design a pathway that fits your team or personal growth journey.</p>
                <a href="{{ route('contact') }}" class="btn-outline mt-5 w-full">Contact Us</a>
            </div>

            @if ($related->isNotEmpty())
                <div class="rounded-2xl border border-gold-100 bg-cream p-6">
                    <h3 class="font-display text-xl">Related Programs</h3>
                    <ul class="mt-4 space-y-3">
                        @foreach ($related as $item)
                            <li>
                                <a href="{{ route('services.show', $item) }}" class="text-sm font-medium text-gold-700 hover:text-gold-800">
                                    {{ $item->title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </div>
</section>
@endsection
