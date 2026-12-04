@extends('layouts.admin')

@section('title', 'Add New Admin')
@section('heading', 'Add New Admin')
@section('subheading', 'Create another administrator account for the panel')

@section('content')
<div class="grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
    <form method="POST" action="{{ route('admin.admins.store') }}" class="admin-card max-w-xl space-y-5" data-loading-text="Creating admin…">
        @csrf
        <div>
            <label class="mb-1 block text-sm font-medium" for="name">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="admin-input" required>
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="admin-input" required>
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        @include('admin.partials.password-field', [
            'name' => 'password',
            'label' => 'Password',
            'autocomplete' => 'new-password',
        ])
        @include('admin.partials.password-field', [
            'name' => 'password_confirmation',
            'label' => 'Confirm Password',
            'id' => 'password_confirmation',
            'autocomplete' => 'new-password',
        ])
        <button type="submit" class="admin-btn">Create Admin</button>
    </form>

    <div class="admin-card overflow-x-auto">
        <h2 class="font-display text-2xl text-ink">Existing Admins</h2>
        <p class="mt-1 text-sm text-slate-500">At least one admin must remain. You cannot delete your own signed-in account.</p>
        <table class="mt-5 min-w-full text-left text-sm">
            <thead class="border-b border-slate-200 text-slate-500">
                <tr>
                    <th class="px-2 py-3">Name</th>
                    <th class="px-2 py-3">Email</th>
                    <th class="px-2 py-3">Created</th>
                    <th class="px-2 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($admins as $admin)
                    @php
                        $isCurrentAdmin = $admin->is(auth()->user());
                        $canDeleteAdmin = ! $isCurrentAdmin && $adminCount > 1;
                    @endphp
                    <tr class="border-b border-slate-100">
                        <td class="px-2 py-3 font-medium">
                            {{ $admin->name }}
                            @if ($isCurrentAdmin)
                                <span class="ml-1 text-xs font-normal text-slate-500">(you)</span>
                            @endif
                        </td>
                        <td class="px-2 py-3">{{ $admin->email }}</td>
                        <td class="px-2 py-3">{{ \App\Support\AppDateTime::date($admin->created_at) }}</td>
                        <td class="px-2 py-3">
                            @if ($canDeleteAdmin)
                                <form method="POST" action="{{ route('admin.admins.destroy', $admin) }}" data-confirm="Delete this admin account?" data-loading-text="Deleting admin…">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-btn-outline text-red-600">Delete</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-2 py-6 text-slate-500">No admin accounts found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
