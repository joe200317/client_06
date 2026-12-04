<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Mind Training Admin</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gold-50/50 text-slate-800">
    <div id="admin-loading" class="pointer-events-none fixed inset-0 z-[100] hidden items-center justify-center bg-ink/40 backdrop-blur-[2px]" aria-live="assertive" aria-busy="false">
        <div class="flex items-center gap-3 rounded-2xl border border-gold-200 bg-white px-5 py-4 shadow-xl">
            <span class="admin-spinner text-gold-600" aria-hidden="true"></span>
            <div>
                <p class="text-sm font-semibold text-ink">Please wait</p>
                <p id="admin-loading-text" class="text-xs text-slate-500">Processing your request…</p>
            </div>
        </div>
    </div>

    <div class="min-h-screen lg:grid lg:grid-cols-[260px_1fr]">
        <aside class="border-r border-slate-200 bg-ink text-white">
            <div class="border-b border-white/10 px-6 py-5">
                <p class="font-display text-2xl">Mind Training</p>
                <p class="text-xs uppercase tracking-[0.18em] text-gold-300">Admin Panel</p>
            </div>
            <nav class="space-y-1 p-4 text-sm">
                @php
                    $links = [
                        ['Dashboard', 'admin.dashboard', null],
                        ['Services', 'admin.services.index', 'admin.services.*'],
                        ['Blogs', 'admin.blogs.index', 'admin.blogs.*'],
                        ['Testimonials', 'admin.testimonials.index', 'admin.testimonials.*'],
                        ['Gallery', 'admin.gallery.index', 'admin.gallery.*'],
                        ['Books', 'admin.books.index', 'admin.books.*'],
                        ['Contacts', 'admin.contacts.index', 'admin.contacts.*'],
                        ['Booked Sessions', 'admin.bookings.index', 'admin.bookings.*'],
                    ];
                @endphp
                @foreach ($links as [$label, $route, $active])
                    <a href="{{ route($route) }}"
                       class="block rounded-lg px-3 py-2.5 transition {{ request()->routeIs($active ?? $route) ? 'bg-gold-500 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                        {{ $label }}
                    </a>
                @endforeach

                <div class="mt-5 border-t border-white/10 pt-4">
                    <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-[0.18em] text-gold-300">Administration</p>
                    <a href="{{ route('admin.admins.create') }}"
                       class="block rounded-lg px-3 py-2.5 transition {{ request()->routeIs('admin.admins.*') ? 'bg-gold-500 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                        Add New Admin
                    </a>
                    <a href="{{ route('admin.password.edit') }}"
                       class="block rounded-lg px-3 py-2.5 transition {{ request()->routeIs('admin.password.*') ? 'bg-gold-500 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                        Change Password
                    </a>
                </div>
            </nav>
        </aside>

        <div class="flex min-h-screen flex-col">
            <header class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-white px-5 py-4 sm:px-8">
                <div>
                    <h1 class="font-display text-2xl text-ink">@yield('heading', 'Dashboard')</h1>
                    <p class="text-sm text-slate-500">@yield('subheading', 'Manage your website content')</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('home') }}" target="_blank" class="admin-btn-outline">View Website ↗</a>
                    <form method="POST" action="{{ route('admin.logout') }}" class="js-admin-process-form" data-loading-text="Signing out…">
                        @csrf
                        <button type="submit" class="admin-btn-outline">Logout</button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-5 sm:p-8">
                @if (session('success'))
                    <div class="mb-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-[11px] font-bold text-white">✓</span>
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-red-600 text-[11px] font-bold text-white">!</span>
                        <p>{{ session('error') }}</p>
                    </div>
                @endif

                @if (session('info'))
                    <div class="mb-5 flex items-start gap-3 rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-800" role="status">
                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-sky-600 text-[11px] font-bold text-white">i</span>
                        <p>{{ session('info') }}</p>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="mb-5 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900" role="status">
                        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-amber-500 text-[11px] font-bold text-white">!</span>
                        <p>{{ session('warning') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                        <p class="font-semibold">Please fix the following:</p>
                        <ul class="mt-2 list-disc space-y-1 pl-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (() => {
            const overlay = document.getElementById('admin-loading');
            const overlayText = document.getElementById('admin-loading-text');

            const showLoading = (message = 'Processing your request…') => {
                if (!overlay) {
                    return;
                }

                if (overlayText) {
                    overlayText.textContent = message;
                }

                overlay.classList.remove('hidden');
                overlay.classList.add('flex');
                overlay.setAttribute('aria-busy', 'true');
                document.body.classList.add('overflow-hidden');
            };

            const markSubmitting = (form) => {
                form.dataset.submitting = '1';
                form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((button) => {
                    button.disabled = true;
                    if (!button.dataset.originalHtml) {
                        button.dataset.originalHtml = button.innerHTML;
                    }
                    button.innerHTML = '<span class="admin-spinner" aria-hidden="true"></span><span>Please wait…</span>';
                });
            };

            document.querySelectorAll('form').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    if (form.dataset.submitting === '1') {
                        event.preventDefault();
                        return;
                    }

                    const confirmMessage = form.dataset.confirm;
                    if (confirmMessage && !window.confirm(confirmMessage)) {
                        event.preventDefault();
                        return;
                    }

                    markSubmitting(form);
                    showLoading(form.dataset.loadingText || 'Processing your request…');
                });
            });

            document.querySelectorAll('a.admin-btn, a.admin-btn-outline').forEach((link) => {
                if (link.target === '_blank') {
                    return;
                }

                link.addEventListener('click', () => {
                    showLoading('Loading page…');
                });
            });

            document.querySelectorAll('.js-toggle-password').forEach((button) => {
                button.addEventListener('click', () => {
                    const input = document.getElementById(button.dataset.target);
                    if (!input) {
                        return;
                    }

                    const showing = input.type === 'text';
                    input.type = showing ? 'password' : 'text';
                    button.setAttribute('aria-pressed', showing ? 'false' : 'true');
                    button.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
                    button.querySelector('.js-eye-open')?.classList.toggle('hidden', !showing);
                    button.querySelector('.js-eye-closed')?.classList.toggle('hidden', showing);
                });
            });

            document.querySelectorAll('.js-image-upload').forEach((wrapper) => {
                const input = wrapper.querySelector('.js-image-input');
                const previewWrap = wrapper.querySelector('.js-image-preview-wrap');
                const preview = wrapper.querySelector('.js-image-preview');
                const removeFlag = wrapper.querySelector('.js-remove-image-flag');
                const error = wrapper.querySelector('.js-image-error');
                const maxKb = Number(wrapper.dataset.maxKb || 4096);
                let objectUrl = null;

                const showError = (message) => {
                    if (!error) {
                        return;
                    }
                    error.textContent = message;
                    error.classList.remove('hidden');
                };

                const clearError = () => {
                    if (!error) {
                        return;
                    }
                    error.textContent = '';
                    error.classList.add('hidden');
                };

                const clearImage = () => {
                    clearError();
                    if (objectUrl) {
                        URL.revokeObjectURL(objectUrl);
                        objectUrl = null;
                    }
                    if (input) {
                        input.value = '';
                        input.removeAttribute('required');
                    }
                    if (preview) {
                        preview.removeAttribute('src');
                    }
                    previewWrap?.classList.add('hidden');
                    if (removeFlag) {
                        removeFlag.value = '1';
                    }
                };

                wrapper.querySelectorAll('.js-clear-image').forEach((button) => {
                    button.addEventListener('click', clearImage);
                });

                input?.addEventListener('change', () => {
                    clearError();
                    const file = input.files?.[0];
                    if (!file) {
                        return;
                    }

                    if (!file.type.startsWith('image/')) {
                        clearImage();
                        showError('Please choose a valid image file.');
                        return;
                    }

                    const sizeKb = file.size / 1024;
                    if (sizeKb > maxKb) {
                        clearImage();
                        showError(`Image is too large (${Math.round(sizeKb)} KB). Maximum allowed is ${maxKb} KB. Choose a smaller file — uploading a new image will replace the previous one.`);
                        return;
                    }

                    if (objectUrl) {
                        URL.revokeObjectURL(objectUrl);
                    }
                    objectUrl = URL.createObjectURL(file);
                    if (preview) {
                        preview.src = objectUrl;
                    }
                    previewWrap?.classList.remove('hidden');
                    if (removeFlag) {
                        removeFlag.value = '0';
                    }
                });
            });
        })();
    </script>
</body>
</html>
