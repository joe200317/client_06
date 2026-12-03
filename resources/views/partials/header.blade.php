@php
    $desktopNavLinks = [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'Mission', 'route' => 'mission-vision'],
        ['label' => 'Programs', 'route' => 'services'],
        ['label' => 'Testimonials', 'route' => 'testimonials'],
        ['label' => 'Blog', 'route' => 'blogs'],
        ['label' => 'Gallery', 'route' => 'gallery'],
        ['label' => 'Books', 'route' => 'books'],
        ['label' => 'Contact', 'route' => 'contact'],
    ];

    $mobileNavLinks = [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'Mission & Vision', 'route' => 'mission-vision'],
        ['label' => 'Programs', 'route' => 'services'],
        ['label' => 'Testimonials', 'route' => 'testimonials'],
        ['label' => 'Blog', 'route' => 'blogs'],
        ['label' => 'Gallery', 'route' => 'gallery'],
        ['label' => 'Books', 'route' => 'books'],
        ['label' => 'Contact', 'route' => 'contact'],
    ];
@endphp

<header class="sticky top-0 z-50 border-b border-gold-100/80 bg-white/95 shadow-sm shadow-gold-100/40 backdrop-blur-md">
    <div class="mx-auto flex h-16 w-full max-w-[90rem] items-center justify-between gap-3 px-4 sm:px-6 lg:h-[72px] lg:gap-4 lg:px-8">
        <a href="{{ route('home') }}" class="flex min-w-0 shrink-0 items-center gap-2.5">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-gold-100 to-gold-200 text-gold-700 ring-1 ring-gold-200 sm:h-10 sm:w-10">
                @include('partials.lotus-icon', ['class' => 'h-5 w-5'])
            </span>
            <span class="min-w-0">
                <span class="block truncate text-sm font-semibold leading-none text-ink sm:text-base">Anand Vinod Dhumal</span>
                <span class="mt-1 block truncate text-[9px] font-medium uppercase tracking-[0.14em] text-gold-600 sm:text-[10px] sm:tracking-[0.16em]">Mind Trainer · Mentor · Author · Coach</span>
            </span>
        </a>

        <nav id="desktop-nav" class="nav-desktop" aria-label="Primary">
            <span id="nav-bubble" class="nav-bubble opacity-0" aria-hidden="true"></span>
            @foreach ($desktopNavLinks as $link)
                @php
                    $isActive = request()->routeIs($link['route']) || request()->routeIs($link['route'].'.*');
                    $visibilityClass = match ($link['desktopOnly'] ?? null) {
                        '2xl' => 'hidden 2xl:inline-flex',
                        'xl' => 'hidden xl:inline-flex',
                        default => '',
                    };
                @endphp
                <a
                    href="{{ route($link['route']) }}"
                    data-nav-link
                    data-nav-key="{{ $link['route'] }}"
                    class="nav-link {{ $visibilityClass }} {{ $isActive ? 'is-active' : '' }}"
                    @if ($isActive) aria-current="page" @endif
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex shrink-0 items-center gap-3 lg:border-l lg:border-gold-200 lg:pl-5">
            <button type="button" class="js-open-booking-modal btn-gold hidden whitespace-nowrap py-2.5 lg:inline-flex">Book a Session</button>
            <button id="mobile-menu-btn" type="button" class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-md border border-gold-200 text-ink transition hover:border-gold-400 hover:bg-gold-50 lg:hidden" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobile-menu">
                <svg id="menu-icon-open" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/></svg>
                <svg id="menu-icon-close" class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="mobile-menu border-gold-100 bg-white lg:hidden" aria-hidden="true">
        <div class="mobile-menu-panel">
            <div class="container-site flex flex-col gap-1 border-t border-gold-100 py-3">
                @foreach ($mobileNavLinks as $link)
                    @php
                        $isActive = request()->routeIs($link['route']) || request()->routeIs($link['route'].'.*');
                    @endphp
                    <a
                        href="{{ route($link['route']) }}"
                        class="rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $isActive ? 'bg-gold-100 text-gold-800' : 'text-ink-soft hover:bg-gold-50 hover:text-gold-700' }}"
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
                <button type="button" class="js-open-booking-modal btn-gold mt-2 w-full">Book a Session</button>
            </div>
        </div>
    </div>
</header>
