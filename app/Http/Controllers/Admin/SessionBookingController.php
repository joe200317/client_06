<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SessionBooking;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SessionBookingController extends Controller
{
    public function index(): View
    {
        return view('admin.bookings.index', [
            'bookings' => SessionBooking::query()
                ->with('service')
                ->latest()
                ->paginate(15),
        ]);
    }

    public function show(SessionBooking $booking): View
    {
        if (! $booking->is_read) {
            $booking->update(['is_read' => true]);
        }

        $booking->loadMissing('service');

        return view('admin.bookings.show', compact('booking'));
    }

    public function destroy(SessionBooking $booking): RedirectResponse
    {
        $booking->delete();

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Booked session deleted.');
    }
}
