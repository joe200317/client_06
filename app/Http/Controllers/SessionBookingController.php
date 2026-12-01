<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSessionBookingRequest;
use App\Models\Service;
use App\Models\SessionBooking;
use Illuminate\Http\RedirectResponse;

class SessionBookingController extends Controller
{
    public function store(StoreSessionBookingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $service = Service::query()->active()->findOrFail($data['service_id']);

        SessionBooking::create([
            ...$data,
            'program' => $service->title,
        ]);

        return redirect()
            ->back()
            ->with('booking_success', 'Thank you! Your session booking request has been received. Our team will contact you shortly.');
    }
}
