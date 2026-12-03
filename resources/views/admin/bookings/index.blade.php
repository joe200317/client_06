@extends('layouts.admin')

@section('title', 'Booked Sessions')
@section('heading', 'Booked Sessions')
@section('subheading', 'Session booking requests from the website')

@section('content')
@if ($bookings->isEmpty())
    @include('admin.partials.empty-state', [
        'title' => 'No booked sessions yet',
        'description' => 'No session bookings have been submitted yet. New requests from the Book a Session modal will show up here.',
    ])
@else
    <div class="admin-card overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-slate-200 text-slate-500">
                <tr>
                    <th class="px-2 py-3">Name</th>
                    <th class="px-2 py-3">Email</th>
                    <th class="px-2 py-3">Category</th>
                    <th class="px-2 py-3">Program</th>
                    <th class="px-2 py-3">Date</th>
                    <th class="px-2 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bookings as $booking)
                    <tr class="border-b border-slate-100 {{ $booking->is_read ? '' : 'bg-gold-50/40' }}">
                        <td class="px-2 py-3 font-medium">
                            {{ $booking->name }}
                            @unless ($booking->is_read)
                                <span class="ml-1 rounded bg-gold-100 px-1.5 py-0.5 text-[10px] uppercase text-gold-700">New</span>
                            @endunless
                        </td>
                        <td class="px-2 py-3">{{ $booking->email }}</td>
                        <td class="px-2 py-3">{{ $booking->category->value }}</td>
                        <td class="px-2 py-3">{{ $booking->program ?? $booking->service?->title ?? '—' }}</td>
                        <td class="px-2 py-3">{{ \App\Support\AppDateTime::dateTime($booking->created_at) }}</td>
                        <td class="px-2 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="admin-btn-outline">View</a>
                                <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" data-confirm="Delete this booking?" data-loading-text="Deleting booking…">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="admin-btn-outline text-red-600">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $bookings->links() }}</div>
    </div>
@endif
@endsection
