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
            'adminCount' => User::query()->count(),
        ]);
    }

    public function store(StoreAdminUserRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect()
            ->route('admin.admins.create')
            ->with('success', 'New admin account created successfully.');
    }

    public function destroy(User $admin): RedirectResponse
    {
        if ($admin->is(auth()->user())) {
            return redirect()
                ->route('admin.admins.create')
                ->with('error', 'You cannot delete the account you are currently signed in with.');
        }

        if (User::query()->count() <= 1) {
            return redirect()
                ->route('admin.admins.create')
                ->with('error', 'At least one admin account must remain.');
        }

        $admin->delete();

        return redirect()
            ->route('admin.admins.create')
            ->with('success', 'Admin account deleted successfully.');
    }
}
