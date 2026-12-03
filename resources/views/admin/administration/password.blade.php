@extends('layouts.admin')

@section('title', 'Change Password')
@section('heading', 'Change Password')
@section('subheading', 'Update the password for the admin account currently logged in')

@section('content')
<div class="mx-auto max-w-xl space-y-5">
    <div class="admin-card flex items-start gap-4">
        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-gold-100 to-gold-200 text-sm font-semibold text-gold-800 ring-1 ring-gold-200">
            {{ strtoupper(\Illuminate\Support\Str::substr($admin->name ?? 'A', 0, 1)) }}
        </span>
        <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-gold-700">Logged in as</p>
            <p class="mt-1 truncate text-lg font-semibold text-ink">{{ $admin->name }}</p>
            <p class="mt-0.5 truncate text-sm text-slate-500">{{ $admin->email }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.password.update') }}" class="admin-card space-y-5" data-loading-text="Updating password…">
        @csrf
        @method('PUT')

        @include('admin.partials.password-field', [
            'name' => 'current_password',
            'label' => 'Current Password',
            'autocomplete' => 'current-password',
        ])
        @include('admin.partials.password-field', [
            'name' => 'password',
            'label' => 'New Password',
            'autocomplete' => 'new-password',
        ])
        @include('admin.partials.password-field', [
            'name' => 'password_confirmation',
            'label' => 'Confirm New Password',
            'id' => 'password_confirmation',
            'autocomplete' => 'new-password',
        ])

        <button type="submit" class="admin-btn">Update Password</button>
    </form>
</div>
@endsection
