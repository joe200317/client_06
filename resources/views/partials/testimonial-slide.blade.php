<article class="testimonial-slide card-soft border-gold-100 bg-gradient-to-b from-white to-gold-50/60 p-5 shadow-sm sm:p-6" @if ($interactive ?? false) tabindex="0" @endif>
    <div class="mb-4 flex items-center gap-3">
        @if ($testimonial->image_url)
            <img
                src="{{ $testimonial->image_url }}"
                alt="{{ $testimonial->name }}"
                class="h-14 w-14 shrink-0 rounded-full object-cover ring-4 ring-gold-100"
                loading="lazy"
            >
        @else
            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-gold-100 font-display text-xl text-gold-700 ring-4 ring-gold-50">
                {{ strtoupper(substr($testimonial->name, 0, 1)) }}
            </div>
        @endif
        <div class="min-w-0">
            <p class="truncate font-semibold text-ink">{{ $testimonial->name }}</p>
            <p class="truncate text-sm text-gold-700">{{ collect([$testimonial->role, $testimonial->company])->filter()->implode(' · ') }}</p>
        </div>
    </div>

    <div class="mb-3 flex gap-0.5 text-gold-500" aria-hidden="true">
        @for ($i = 0; $i < ($testimonial->rating ?? 5); $i++)
            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
        @endfor
    </div>

    <p class="line-clamp-6 flex-1 text-[15px] leading-relaxed text-ink-soft">“{{ $testimonial->quote }}”</p>
</article>
