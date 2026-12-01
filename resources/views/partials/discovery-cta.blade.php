@props([
    'eyebrow' => 'Not sure where to start?',
    'title' => 'Book a discovery session',
    'text' => 'Tell us your goals and we’ll recommend the right 1-to-1 or corporate program for you or your team.',
    'showContact' => true,
])

<div {{ $attributes->merge(['class' => 'discovery-cta relative max-w-xl overflow-hidden rounded-2xl border border-gold-300/40 p-5 text-white shadow-lg shadow-gold-900/20 sm:p-6']) }}>
    <div class="absolute inset-0 bg-gradient-to-br from-gold-800 via-gold-700 to-ink" aria-hidden="true"></div>
    <div class="absolute inset-0 opacity-50" style="background-image: radial-gradient(circle at 20% 30%, rgba(244,234,211,0.28), transparent 42%), radial-gradient(circle at 85% 70%, rgba(212,183,106,0.22), transparent 40%);" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full border border-gold-300/25" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-8 left-8 h-20 w-20 rounded-full border border-gold-200/20" aria-hidden="true"></div>
    <span class="pointer-events-none absolute right-4 top-4 text-gold-200/25" aria-hidden="true">
        @include('partials.lotus-icon', ['class' => 'h-10 w-10'])
    </span>

    <div class="relative">
        <p class="text-[10px] font-semibold uppercase tracking-[0.2em] text-gold-200">{{ $eyebrow }}</p>
        <h3 class="mt-2 font-display text-xl text-white sm:text-2xl">{{ $title }}</h3>
        <p class="mt-2 text-sm leading-relaxed text-gold-50/85">{{ $text }}</p>
        <div class="mt-5 flex flex-col gap-2.5 sm:flex-row sm:gap-3">
            <button type="button" class="js-open-booking-modal btn-gold w-full py-2.5 sm:w-auto">Book a Session</button>
            @if ($showContact)
                <a href="{{ route('contact') }}" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md border border-gold-200/40 bg-white/5 px-5 py-2.5 text-sm font-semibold text-gold-50 transition hover:border-gold-100 hover:bg-white/10 sm:w-auto">
                    Contact Us
                </a>
            @endif
        </div>
    </div>
</div>
