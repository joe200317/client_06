@extends('layouts.app')

@section('title', 'Books')
@section('meta_description', 'Let Your Mindset Upgrade Your Future by Anand Vinod Dhumal — practical chapters on self-belief, habits, family, skills, leadership, and growth.')

@section('content')
@include('partials.page-hero', [
    'eyebrow' => 'Books',
    'title' => 'Let Your Mindset Upgrade Your Future',
    'subtitle' => 'By Anand Vinod Dhumal — success becomes more meaningful when you understand what you want it to bring into your life.',
    'image' => asset('images/static/books-banner.jpg'),
    'imageAlt' => 'Book by Anand Vinod Dhumal',
    'objectPosition' => 'object-[70%_center]',
])

{{-- Small section above books --}}
<section class="relative overflow-hidden border-b border-gold-100 bg-gradient-to-r from-gold-50 via-white to-gold-100/60 py-8 sm:py-9">
    <div class="container-site relative flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
        <div class="max-w-xl">
            <p class="eyebrow mb-1">Keep growing</p>
            <h2 class="font-display text-xl text-ink sm:text-2xl">Reads that support a <span class="text-gradient-gold">trained mind</span></h2>
            <p class="mt-1.5 text-sm text-ink-soft">Practical books on focus, leadership presence, and everyday mindfulness.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach (['Focus', 'Leadership', 'Habits'] as $tag)
                <span class="rounded-full border border-gold-200 bg-white px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-gold-700">{{ $tag }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- Book grid --}}
<section class="section-pad relative overflow-hidden bg-white/80" aria-labelledby="books-heading">
    <div class="pointer-events-none absolute -right-10 top-10 h-40 w-40 rounded-full bg-gold-100/70 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative mb-7 max-w-2xl text-center">
        <p class="eyebrow">Collection</p>
        <h2 id="books-heading" class="section-title">Explore our <span class="text-gradient-gold">book shelf</span></h2>
    </div>
    <div class="container-site relative grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($books as $book)
            <article class="book-card group">
                <div class="relative mx-auto h-48 w-full overflow-hidden bg-gold-100 sm:h-52">
                    @if ($book->cover_image_url)
                        <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]" loading="lazy">
                    @else
                        <div class="flex h-full items-center justify-center px-6 text-center font-display text-xl text-gold-700">{{ $book->title }}</div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-ink/50 via-transparent to-transparent opacity-80"></div>
                    @if ($book->price)
                        <span class="absolute right-3 top-3 rounded-full bg-white/95 px-2.5 py-1 text-xs font-semibold text-gold-800 shadow-sm">
                            ₹{{ number_format($book->price, 0) }}
                        </span>
                    @endif
                </div>
                <div class="flex flex-1 flex-col p-4 sm:p-5">
                    <h2 class="font-display text-xl text-ink transition group-hover:text-gold-800">{{ $book->title }}</h2>
                    @if ($book->author)
                        <p class="mt-1 text-sm text-gold-700">By {{ $book->author }}</p>
                    @endif
                    <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-ink-soft">{{ $book->description }}</p>
                    <a href="{{ route('books.show', $book) }}" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-gold-700 transition group-hover:gap-2 group-hover:text-gold-800">
                        View details <span aria-hidden="true">→</span>
                    </a>
                </div>
            </article>
        @empty
            <p class="text-ink-soft sm:col-span-2 lg:col-span-3">Books will be listed here soon.</p>
        @endforelse
    </div>
</section>

{{-- Small section below books --}}
<section class="relative overflow-hidden bg-gradient-to-b from-gold-50 to-white py-10 sm:py-12">
    <div class="container-site relative grid items-center gap-6 lg:grid-cols-2 lg:gap-10">
        <div>
            <p class="eyebrow">Beyond reading</p>
            <h2 class="font-display text-xl text-ink sm:text-2xl">Pair a book with <span class="text-gradient-gold">live practice</span></h2>
            <p class="mt-2 text-sm leading-relaxed text-ink-soft">Insights stick faster when you train with facilitation. Explore programs or book a discovery call.</p>
        </div>
        @include('partials.discovery-cta', [
            'eyebrow' => 'Go deeper',
            'title' => 'Train what you read',
            'text' => 'Turn ideas from the page into daily leadership habits with guided Mind Training.',
            'class' => 'w-full max-w-none',
        ])
    </div>
</section>
@endsection
