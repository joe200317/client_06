@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Overview of your Mind Training website content')

@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    @foreach ([
        ['Services', $stats['services'], route('admin.services.index')],
        ['Blogs', $stats['blogs'], route('admin.blogs.index')],
        ['Testimonials', $stats['testimonials'], route('admin.testimonials.index')],
        ['Gallery', $stats['gallery'], route('admin.gallery.index')],
        ['Books', $stats['books'], route('admin.books.index')],
        ['Contacts', $stats['contacts'], route('admin.contacts.index')],
    ] as [$label, $count, $url])
        <a href="{{ $url }}" class="admin-card transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm text-slate-500">{{ $label }}</p>
            <p class="mt-2 font-display text-4xl text-ink">{{ $count }}</p>
        </a>
    @endforeach
</div>

<div class="mt-8 admin-card">
    <div class="mb-4 flex items-center justify-between gap-3">
        <div>
            <h2 class="font-display text-2xl text-ink">Recent Contact Messages</h2>
            <p class="text-sm text-slate-500">{{ $stats['unread_contacts'] }} unread</p>
        </div>
        <a href="{{ route('admin.contacts.index') }}" class="admin-btn-outline">View all</a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-slate-200 text-slate-500">
                <tr>
                    <th class="px-2 py-3 font-medium">Name</th>
                    <th class="px-2 py-3 font-medium">Email</th>
                    <th class="px-2 py-3 font-medium">Program</th>
                    <th class="px-2 py-3 font-medium">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentContacts as $contact)
                    <tr class="border-b border-slate-100">
                        <td class="px-2 py-3">
                            <a href="{{ route('admin.contacts.show', $contact) }}" class="font-medium text-gold-700 hover:underline">
                                {{ $contact->name }}
                                @unless ($contact->is_read)
                                    <span class="ml-1 rounded bg-gold-100 px-1.5 py-0.5 text-[10px] uppercase text-gold-700">New</span>
                                @endunless
                            </a>
                        </td>
                        <td class="px-2 py-3">{{ $contact->email }}</td>
                        <td class="px-2 py-3">{{ $contact->program ?? '—' }}</td>
                        <td class="px-2 py-3">{{ $contact->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-2 py-6 text-slate-500">No contact submissions yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
