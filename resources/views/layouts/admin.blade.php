<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — Mind Training Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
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
                    ];
                @endphp
                @foreach ($links as [$label, $route, $active])
                    <a href="{{ route($route) }}"
                       class="block rounded-lg px-3 py-2.5 transition {{ request()->routeIs($active ?? $route) ? 'bg-gold-500 text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                        {{ $label }}
                    </a>
                @endforeach
                <a href="{{ route('home') }}" target="_blank" class="mt-4 block rounded-lg px-3 py-2.5 text-white/75 hover:bg-white/10 hover:text-white">View Website ↗</a>
            </nav>
        </aside>

        <div class="flex min-h-screen flex-col">
            <header class="flex items-center justify-between border-b border-slate-200 bg-white px-5 py-4 sm:px-8">
                <div>
                    <h1 class="font-display text-2xl text-ink">@yield('heading', 'Dashboard')</h1>
                    <p class="text-sm text-slate-500">@yield('subheading', 'Manage your website content')</p>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="admin-btn-outline">Logout</button>
                </form>
            </header>

            <main class="flex-1 p-5 sm:p-8">
                @if (session('success'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <ul class="list-disc space-y-1 pl-4">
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
</body>
</html>
