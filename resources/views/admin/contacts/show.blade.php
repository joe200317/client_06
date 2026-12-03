@extends('layouts.admin')

@section('title', 'Contact Details')
@section('heading', 'Contact Message')
@section('subheading', 'Submitted on '.\App\Support\AppDateTime::dateTime($contact->created_at))

@section('content')
<div class="admin-card max-w-3xl space-y-5">
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <p class="text-xs uppercase tracking-wide text-slate-500">Name</p>
            <p class="mt-1 font-medium">{{ $contact->name }}</p>
        </div>
        <div>
            <p class="text-xs uppercase tracking-wide text-slate-500">Email</p>
            <p class="mt-1 font-medium"><a href="mailto:{{ $contact->email }}" class="text-gold-700 hover:underline">{{ $contact->email }}</a></p>
        </div>
        <div>
            <p class="text-xs uppercase tracking-wide text-slate-500">Mobile</p>
            <p class="mt-1 font-medium">{{ $contact->mobile ?? '—' }}</p>
        </div>
        <div>
            <p class="text-xs uppercase tracking-wide text-slate-500">Organisation</p>
            <p class="mt-1 font-medium">{{ $contact->organization ?? '—' }}</p>
        </div>
        <div class="sm:col-span-2">
            <p class="text-xs uppercase tracking-wide text-slate-500">Program</p>
            <p class="mt-1 font-medium">{{ $contact->program ?? '—' }}</p>
        </div>
    </div>
    <div>
        <p class="text-xs uppercase tracking-wide text-slate-500">Message</p>
        <p class="mt-2 whitespace-pre-line leading-relaxed text-slate-700">{{ $contact->message }}</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.contacts.index') }}" class="admin-btn-outline">Back</a>
        <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}" data-confirm="Delete this message?" data-loading-text="Deleting message…">
            @csrf @method('DELETE')
            <button type="submit" class="admin-btn-outline text-red-600">Delete</button>
        </form>
    </div>
</div>
@endsection
