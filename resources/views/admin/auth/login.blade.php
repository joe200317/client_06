<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — Mind Training</title>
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
                <input id="password" type="password" name="password" class="input-field" required>
            </div>
            <label class="flex items-center gap-2 text-sm text-ink-soft">
                <input type="checkbox" name="remember" class="rounded border-line text-gold-600 focus:ring-gold-500">
                Remember me
            </label>
            <button type="submit" class="btn-gold w-full">Sign In</button>
        </form>
    </div>
</body>
</html>
