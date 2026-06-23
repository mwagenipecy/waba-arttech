<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAdminUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        $admins = User::query()
            ->where('is_admin', true)
            ->orderBy('name')
            ->get();

        return view('admin.users.index', compact('admins'));
    }

    public function store(StoreAdminUserRequest $request): RedirectResponse
    {
        User::create([
            'name' => $request->string('name')->value(),
            'email' => $request->string('email')->value(),
            'password' => $request->string('password')->value(),
            'is_admin' => true,
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Admin account created successfully.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if (! $user->is_admin) {
            abort(404);
        }

        if ($user->id === auth()->id()) {
            return back()->withErrors(['admin' => 'You cannot remove your own admin account.']);
        }

        if (User::where('is_admin', true)->count() <= 1) {
            return back()->withErrors(['admin' => 'At least one admin must remain in the system.']);
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Admin account removed.');
    }
}
