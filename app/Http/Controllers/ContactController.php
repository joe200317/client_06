<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\ContactSubmission;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('pages.contact', [
            'services' => Service::active()->get(),
        ]);
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        ContactSubmission::create($request->validated());

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you for reaching out. Our team will connect with you shortly.');
    }
}
