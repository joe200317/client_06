<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('pages.services', [
            'services' => Service::active()->get(),
        ]);
    }

    public function show(Service $service): View
    {
        abort_unless($service->is_active, 404);

        return view('pages.service-show', [
            'service' => $service,
            'related' => Service::active()->where('id', '!=', $service->id)->take(3)->get(),
        ]);
    }
}
