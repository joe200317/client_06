@extends('layouts.admin')

@section('title', 'Booking Details')
@section('heading', 'Booked Session')
@section('subheading', 'Submitted on '.\App\Support\AppDateTime::dateTime($booking->created_at))

@section('content')
<div class="admin-card max-w-3xl space-y-5">
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <p class="text-xs uppercase tracking-wide text-slate-500">Name</p>
            <p class="mt-1 font-medium">{{ $booking->name }}</p>
        </div>
        <div>
            <p class="text-xs uppercase tracking-wide text-slate-500">Email</p>
            <p class="mt-1 font-medium"><a href="mailto:{{ $booking->email }}" class="text-gold-700 hover:underline">{{ $booking->email }}</a></p>
        </div>
        <div>
            <p class="text-xs uppercase tracking-wide text-slate-500">Category</p>
            <p class="mt-1 font-medium">{{ $booking->category->value }}</p>
        </div>
        <div>
            <p class="text-xs uppercase tracking-wide text-slate-500">Program</p>
            <p class="mt-1 font-medium">{{ $booking->program ?? $booking->service?->title ?? '—' }}</p>
        </div>
    </div>
    <div>
        <p class="text-xs uppercase tracking-wide text-slate-500">Message</p>
        <p class="mt-2 whitespace-pre-line leading-relaxed text-slate-700">{{ $booking->message }}</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.bookings.index') }}" class="admin-btn-outline">Back</a>
        <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" data-confirm="Delete this booking?" data-loading-text="Deleting booking…">
            @csrf @method('DELETE')
            <button type="submit" class="admin-btn-outline text-red-600">Delete</button>
        </form>
    </div>
</div>
@endsection
