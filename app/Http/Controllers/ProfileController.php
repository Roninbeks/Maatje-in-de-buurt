<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class ProfileController extends Controller
{
    public function showColleagues()
    {
        $users = User::with('role')
            ->whereHas('role', function ($query) {
                $query->whereIn('name', ['teamleader', 'colleague']);
            })
            ->get();

        $roles = Role::whereIn('name', ['teamleader', 'colleague'])->get(['id', 'name']);

        return Inertia::render('profile/colleague', [
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    public function storeRoles(Request $request)
    {
        $correctRoleId = Role::whereIn('name', ['teamleader', 'colleague'])
            ->pluck('id')
            ->toArray();

        $request->validate([
            'role_ids' => ['required', 'array'],
            'role_ids.*' => ['required', 'integer', 'in:'.implode(',', $correctRoleId)],
        ]);

        foreach ($request->role_ids as $userId => $roleId) {
            if ((int) $userId === (int) auth()->id()) {
                continue;
            }

            User::where('id', $userId)
                ->whereHas('role', function ($query) {
                    $query->whereIn('name', ['teamleader', 'colleague']);
                })
                ->update(['role_id' => $roleId]);
        }

        return redirect()->route('colleague');
    }

    public function createColleagues(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        ]);

        $role = Role::where('name', 'colleague')->first();

        $temporaryPassword = Str::random(16);

        $user = new User;
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = Hash::make($temporaryPassword);
        $user->role_id = $role->id;
        $user->save();

        return redirect()
            ->route('colleague')
            ->with('temporaryPassword', $temporaryPassword);
    }


    public function updateColleague(Request $request, User $user)
    {
        abort_unless(auth()->user()->role?->name === 'teamleader', 403);
        abort_if($user->id === auth()->id(), 403);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        User::where('id', $user->id)
            ->whereHas('role', function ($query) {
                $query->whereIn('name', ['teamleader', 'colleague']);
            })
            ->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

        return redirect()->route('colleague');
    }

    public function destroyColleague(User $user)
    {
        abort_unless(auth()->user()->role?->name === 'teamleader', 403);
        abort_if($user->id === auth()->id(), 403);

        User::where('id', $user->id)
            ->whereHas('role', function ($query) {
                $query->whereIn('name', ['teamleader', 'colleague']);
            })
            ->delete();

        return redirect()->route('colleague');
    }


    public function showUsers()
    {
        return Inertia::render('profile/user', []);
    }
}
