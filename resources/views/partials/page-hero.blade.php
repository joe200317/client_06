@props([
    'title',
    'subtitle' => null,
    'image' => asset('images/static/hero-office.jpg'),
    'imageAlt' => 'Mind Training corporate mind wellness',
    'eyebrow' => 'Mind Training',
    'objectPosition' => 'object-center',
])

<section class="page-hero-banner relative isolate overflow-hidden border-b border-gold-200/60">
    {{-- Soft gold base on the text side only --}}
    <div class="absolute inset-0 bg-gradient-to-r from-[#f8f1df] via-[#f3ead3] to-gold-200/70" aria-hidden="true"></div>

    {{-- Mobile: taller image, text card overlaps ~30% --}}
    <div class="relative h-60 overflow-hidden sm:hidden">
        <img
            src="{{ $image }}"
            alt="{{ $imageAlt }}"
            class="h-full w-full object-cover {{ $objectPosition }}"
            width="1200"
            height="700"
            fetchpriority="high"
        >
        {{-- Very light bottom blend only (no heavy wash) --}}
        <div class="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-[#f8f1df] to-transparent"></div>
    </div>

    {{-- Desktop/tablet: image on right with narrow seam fade --}}
    <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-[56%] sm:block lg:w-[54%]" aria-hidden="true">
        <img
            src="{{ $image }}"
            alt=""
            class="h-full w-full object-cover {{ $objectPosition }}"
            width="1600"
            height="900"
            fetchpriority="high"
        >
        {{-- Thin seam only — keep photo details visible --}}
        <div class="absolute inset-y-0 left-0 w-16 bg-gradient-to-r from-[#f3ead3] to-transparent lg:w-20"></div>
    </div>

    {{-- Decorative accents (desktop) --}}
    <div class="pointer-events-none absolute inset-0 hidden sm:block" aria-hidden="true">
        <span class="hero-orb left-[7%] top-[20%] h-2.5 w-2.5 animate-[heroFloat_6s_ease-in-out_infinite]"></span>
        <span class="hero-orb left-[16%] bottom-[18%] h-2 w-2 animate-[heroFloat_7s_ease-in-out_infinite_reverse]"></span>
        <span class="absolute left-[5%] top-[14%] text-gold-400/30">
            @include('partials.lotus-icon', ['class' => 'h-12 w-12'])
        </span>
        <span class="absolute bottom-[16%] left-[12%] h-12 w-12 rounded-full border border-gold-300/35"></span>
    </div>

    <div class="container-site relative z-10 -mt-16 grid items-center pb-8 pt-0 sm:mt-0 sm:min-h-[20rem] sm:py-10 lg:min-h-[22rem] lg:grid-cols-2 lg:py-12">
        <div class="relative max-w-xl rounded-2xl border border-gold-200/60 bg-gradient-to-br from-[#fbf7eb]/95 via-gold-50/90 to-gold-100/75 p-5 shadow-[0_12px_36px_-18px_rgba(148,117,24,0.4)] sm:bg-gradient-to-br sm:from-white/70 sm:via-gold-50/80 sm:to-gold-100/55 sm:p-6 lg:p-7">
            <div class="mb-2.5 flex items-center gap-2">
                <span class="h-px w-7 bg-gradient-to-r from-gold-500 to-transparent" aria-hidden="true"></span>
                <p class="eyebrow mb-0">{{ $eyebrow }}</p>
            </div>
            <h1 class="font-display text-2xl leading-snug text-balance sm:text-3xl lg:text-[2.1rem]">
                <span class="text-gradient-gold">{{ $title }}</span>
            </h1>
            @if ($subtitle)
                <p class="mt-3 max-w-md text-sm leading-relaxed text-ink-soft sm:text-[15px]">
                    {{ $subtitle }}
                </p>
            @endif
            <div class="mt-4 flex items-center gap-3">
                <div class="h-1 w-12 rounded-full bg-gradient-to-r from-gold-600 to-gold-300" aria-hidden="true"></div>
                <div class="flex gap-1.5" aria-hidden="true">
                    <span class="h-1.5 w-1.5 rounded-full bg-gold-400 animate-pulse"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-gold-300 animate-pulse [animation-delay:200ms]"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-gold-200 animate-pulse [animation-delay:400ms]"></span>
                </div>
            </div>
        </div>
        <div class="hidden lg:block" aria-hidden="true"></div>
    </div>
</section>
