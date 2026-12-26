<?php

namespace App\Http\Controllers\Backend;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display all users and their assigned roles.
     */
    public function index(): View
    {
        return view('backend.users.index', [
            'users' => User::orderBy('id')->get(),
            'roles' => UserRole::cases(),
        ]);
    }

    /**
     * Update a user's assigned role.
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::enum(UserRole::class)],
        ]);

        if ($request->user()->is($user) && $validated['role'] !== UserRole::Admin->value) {
            return back()->withErrors([
                'role' => 'You cannot remove your own admin role.',
            ]);
        }

        $newRole = UserRole::from($validated['role']);
        $user->update(['role' => $newRole]);

        return redirect()
            ->route('users.index')
            ->with('status', "Updated {$user->name}'s role to {$newRole->label()}.");
    }
}
