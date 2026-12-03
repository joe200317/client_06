<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Anand Vinod Dhumal — Mind Trainer, Mentor, Author, and Life, Health & Wellness Coach helping students, professionals, and business owners grow with clarity.')">
    <title>@yield('title', 'Anand Vinod Dhumal') — Mind Trainer | Mentor | Author</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.booking-modal')

    @if (session('booking_success'))
        <div id="booking-toast" class="fixed bottom-4 left-4 right-4 z-50 mx-auto max-w-md rounded-xl border border-gold-300 bg-white px-4 py-3 text-sm text-ink shadow-lg sm:left-auto sm:right-6">
            {{ session('booking_success') }}
        </div>
    @endif

    <script>
        (() => {
            const button = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const iconOpen = document.getElementById('menu-icon-open');
            const iconClose = document.getElementById('menu-icon-close');

            if (!button || !menu) {
                return;
            }

            const setMenuOpen = (open) => {
                menu.classList.toggle('is-open', open);
                menu.setAttribute('aria-hidden', open ? 'false' : 'true');
                button.setAttribute('aria-expanded', open ? 'true' : 'false');
                iconOpen?.classList.toggle('hidden', open);
                iconClose?.classList.toggle('hidden', !open);
            };

            button.addEventListener('click', () => {
                setMenuOpen(!menu.classList.contains('is-open'));
            });

            menu.querySelectorAll('a, .js-open-booking-modal').forEach((item) => {
                item.addEventListener('click', () => setMenuOpen(false));
            });

            window.addEventListener('resize', () => {
                if (window.matchMedia('(min-width: 1024px)').matches) {
                    setMenuOpen(false);
                }
            });
        })();

        (() => {
            const nav = document.getElementById('desktop-nav');
            const bubble = document.getElementById('nav-bubble');
            if (!nav || !bubble) {
                return;
            }

            const links = Array.from(nav.querySelectorAll('[data-nav-link]'));
            const storageKey = 'mindtraining-nav-from';

            const moveBubble = (link, { animate = true } = {}) => {
                if (!link) {
                    return;
                }

                const navRect = nav.getBoundingClientRect();
                const linkRect = link.getBoundingClientRect();
                const left = linkRect.left - navRect.left;
                const top = linkRect.top - navRect.top;
                const width = linkRect.width;
                const height = linkRect.height;

                if (!animate) {
                    bubble.style.transition = 'none';
                }

                bubble.style.top = `${top}px`;
                bubble.style.left = `${left}px`;
                bubble.style.width = `${width}px`;
                bubble.style.height = `${height}px`;
                bubble.style.transform = 'none';
                bubble.classList.remove('opacity-0');

                if (!animate) {
                    bubble.offsetHeight;
                    bubble.style.transition = '';
                }
            };

            const activeLink = links.find((link) => link.classList.contains('is-active')) || links[0];
            const previousKey = sessionStorage.getItem(storageKey);
            const previousLink = previousKey
                ? links.find((link) => link.dataset.navKey === previousKey)
                : null;

            if (previousLink && activeLink && previousLink !== activeLink) {
                moveBubble(previousLink, { animate: false });
                requestAnimationFrame(() => moveBubble(activeLink, { animate: true }));
            } else {
                moveBubble(activeLink, { animate: false });
            }

            sessionStorage.removeItem(storageKey);

            links.forEach((link) => {
                link.addEventListener('mouseenter', () => moveBubble(link));
                link.addEventListener('focus', () => moveBubble(link));
                link.addEventListener('click', () => {
                    sessionStorage.setItem(storageKey, link.dataset.navKey || '');
                    moveBubble(link);
                });
            });

            nav.addEventListener('mouseleave', () => moveBubble(activeLink));
            window.addEventListener('resize', () => moveBubble(activeLink, { animate: false }));
        })();

        (() => {
            const modal = document.getElementById('booking-modal');
            if (!modal) {
                return;
            }

            const openModal = () => {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.documentElement.classList.add('overflow-hidden');
                document.body.classList.add('overflow-hidden');
                document.getElementById('booking-name')?.focus();
            };

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.documentElement.classList.remove('overflow-hidden');
                document.body.classList.remove('overflow-hidden');
            };

            document.querySelectorAll('.js-open-booking-modal').forEach((button) => {
                button.addEventListener('click', (event) => {
                    event.preventDefault();
                    openModal();
                });
            });

            document.querySelectorAll('.js-close-booking-modal').forEach((button) => {
                button.addEventListener('click', closeModal);
            });

            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });

            @if ($errors->any() && old('_form') === 'session_booking')
                openModal();
            @endif

            const toast = document.getElementById('booking-toast');
            if (toast) {
                setTimeout(() => toast.remove(), 5000);
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
