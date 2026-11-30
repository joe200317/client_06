@php
    $navLinks = [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'Programs', 'route' => 'services'],
        ['label' => 'Testimonials', 'route' => 'testimonials'],
        ['label' => 'Blog', 'route' => 'blogs'],
        ['label' => 'Gallery', 'route' => 'gallery'],
        ['label' => 'Books', 'route' => 'books'],
        ['label' => 'Contact', 'route' => 'contact'],
    ];
@endphp

<header class="sticky top-0 z-50 border-b border-line bg-white/95 backdrop-blur">
    <div class="container-site flex h-16 items-center justify-between gap-4 lg:h-[72px]">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-gold-50 text-gold-600">
                @include('partials.lotus-icon', ['class' => 'h-5 w-5'])
            </span>
            <span>
                <span class="block text-base font-semibold leading-none text-ink">Mind Training</span>
                <span class="mt-1 block text-[10px] font-medium uppercase tracking-[0.16em] text-gold-600">Corporate Mind Wellness</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex">
            @foreach ($navLinks as $link)
                <a href="{{ route($link['route']) }}"
                   class="rounded-md px-3 py-2 text-[13px] font-medium transition {{ request()->routeIs($link['route']) || request()->routeIs($link['route'].'.*') ? 'text-gold-700' : 'text-ink-soft hover:text-ink' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-3">
            <a href="{{ route('contact') }}" class="btn-gold hidden py-2.5 sm:inline-flex">Book a Session</a>
            <button id="mobile-menu-btn" type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-line text-ink lg:hidden" aria-label="Toggle menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden border-t border-line bg-white lg:hidden">
        <div class="container-site flex flex-col gap-1 py-3">
            @foreach ($navLinks as $link)
                <a href="{{ route($link['route']) }}" class="rounded-md px-3 py-2.5 text-sm font-medium text-ink-soft hover:bg-gold-50 hover:text-gold-700">
                    {{ $link['label'] }}
                </a>
            @endforeach
            <a href="{{ route('mission-vision') }}" class="rounded-md px-3 py-2.5 text-sm font-medium text-ink-soft hover:bg-gold-50 hover:text-gold-700">Mission & Vision</a>
            <a href="{{ route('contact') }}" class="btn-gold mt-2 w-full">Book a Session</a>
        </div>
    </div>
</header>
