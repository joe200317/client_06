<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAdminUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function create(): View
    {
        return view('admin.administration.create', [
            'admins' => User::query()->latest()->get(['id', 'name', 'email', 'created_at']),
        ]);
    }

    public function store(StoreAdminUserRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect()
            ->route('admin.admins.create')
            ->with('success', 'New admin account created successfully.');
    }
}
