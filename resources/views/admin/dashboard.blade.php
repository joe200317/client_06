@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'Overview of your Mind Training website content')

@section('content')
@php
    $statCards = [
        ['Services', $stats['services'], route('admin.services.index'), 'Programs & offerings'],
        ['Blogs', $stats['blogs'], route('admin.blogs.index'), 'Articles & updates'],
        ['Testimonials', $stats['testimonials'], route('admin.testimonials.index'), 'Client stories'],
        ['Gallery', $stats['gallery'], route('admin.gallery.index'), 'Visual highlights'],
        ['Books', $stats['books'], route('admin.books.index'), 'Published titles'],
        ['Contacts', $stats['contacts'], route('admin.contacts.index'), 'Inbox messages'],
        ['Booked Sessions', $stats['bookings'], route('admin.bookings.index'), 'Session requests'],
    ];
    $primaryStats = array_slice($statCards, 0, 4);
    $secondaryStats = array_slice($statCards, 4);
@endphp

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($primaryStats as [$label, $count, $url, $hint])
        <a href="{{ $url }}" class="admin-stat-card">
            <p class="text-sm font-medium text-gold-700">{{ $label }}</p>
            <p class="mt-3 font-display text-4xl text-ink">{{ $count }}</p>
            <p class="mt-auto pt-4 text-xs text-gold-600">{{ $hint }}</p>
        </a>
    @endforeach
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($secondaryStats as [$label, $count, $url, $hint])
        <a href="{{ $url }}" class="admin-stat-card">
            <p class="text-sm font-medium text-gold-700">{{ $label }}</p>
            <p class="mt-3 font-display text-4xl text-ink">{{ $count }}</p>
            <p class="mt-auto pt-4 text-xs text-gold-600">{{ $hint }}</p>
        </a>
    @endforeach
</div>

<div class="mt-8 grid gap-6 xl:grid-cols-2">
    <div class="admin-card border-gold-100 bg-gradient-to-b from-white to-gold-50/40">
        <div class="mb-4 flex items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-2xl text-ink">Recent Contact Messages</h2>
                <p class="text-sm text-gold-700">{{ $stats['unread_contacts'] }} unread</p>
            </div>
            <a href="{{ route('admin.contacts.index') }}" class="admin-btn-outline">View all</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-gold-100 text-gold-700">
                    <tr>
                        <th class="px-2 py-3 font-medium">Name</th>
                        <th class="px-2 py-3 font-medium">Email</th>
                        <th class="px-2 py-3 font-medium">Program</th>
                        <th class="px-2 py-3 font-medium">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentContacts as $contact)
                        <tr class="border-b border-gold-50">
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
                            <td class="px-2 py-3">{{ \App\Support\AppDateTime::date($contact->created_at) }}</td>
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

    <div class="admin-card border-gold-100 bg-gradient-to-b from-white to-gold-50/40">
        <div class="mb-4 flex items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-2xl text-ink">Recent Booked Sessions</h2>
                <p class="text-sm text-gold-700">{{ $stats['unread_bookings'] }} unread</p>
            </div>
            <a href="{{ route('admin.bookings.index') }}" class="admin-btn-outline">View all</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="border-b border-gold-100 text-gold-700">
                    <tr>
                        <th class="px-2 py-3 font-medium">Name</th>
                        <th class="px-2 py-3 font-medium">Category</th>
                        <th class="px-2 py-3 font-medium">Program</th>
                        <th class="px-2 py-3 font-medium">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentBookings as $booking)
                        <tr class="border-b border-gold-50">
                            <td class="px-2 py-3">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="font-medium text-gold-700 hover:underline">
                                    {{ $booking->name }}
                                    @unless ($booking->is_read)
                                        <span class="ml-1 rounded bg-gold-100 px-1.5 py-0.5 text-[10px] uppercase text-gold-700">New</span>
                                    @endunless
                                </a>
                            </td>
                            <td class="px-2 py-3">{{ $booking->category->value }}</td>
                            <td class="px-2 py-3">{{ $booking->program ?? '—' }}</td>
                            <td class="px-2 py-3">{{ \App\Support\AppDateTime::date($booking->created_at) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-2 py-6 text-slate-500">No booked sessions yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
