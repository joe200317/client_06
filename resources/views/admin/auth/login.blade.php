<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — Mind Training</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-canvas px-4">
    <div class="w-full max-w-md rounded-xl border border-line bg-white p-8 shadow-sm">
        <div class="mb-8 text-center">
            <p class="font-display text-2xl text-ink">Mind Training</p>
            <p class="mt-1 text-sm text-ink-soft">Admin Panel Login</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label class="label-field" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="input-field" required autofocus>
            </div>
            <div>
                <label class="label-field" for="password">Password</label>
                <div class="relative">
                    <input id="password" type="password" name="password" class="input-field pr-12" required>
                    <button
                        type="button"
                        class="js-toggle-password absolute inset-y-0 right-0 inline-flex w-12 items-center justify-center text-ink-soft transition hover:text-gold-700"
                        data-target="password"
                        aria-label="Show password"
                        aria-pressed="false"
                    >
                        <svg class="js-eye-open h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>
                            <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                        </svg>
                        <svg class="js-eye-closed hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M10.6 10.6A3 3 0 0012 15a3 3 0 002.4-4.8M9.9 5.2A10.4 10.4 0 0112 5c6 0 9.5 7 9.5 7a17.7 17.7 0 01-3.2 3.9M6.1 6.1A17.5 17.5 0 002.5 12S6 19 12 19a10.6 10.6 0 004.1-.8"/>
                        </svg>
                    </button>
                </div>
            </div>
            <label class="flex items-center gap-2 text-sm text-ink-soft">
                <input type="checkbox" name="remember" class="rounded border-line text-gold-600 focus:ring-gold-500">
                Remember me
            </label>
            <button type="submit" class="btn-gold w-full">Sign In</button>
        </form>
    </div>

    <script>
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
    </script>
</body>
</html>
