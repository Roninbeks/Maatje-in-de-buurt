<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class ColleagueController extends Controller
{
    public function showColleagues()
    {
        $users = User::role(['teamleader', 'colleague'])
            ->with('roles')
            ->get();

        $roles = Role::whereIn('name', ['teamleader', 'colleague'])
            ->get(['id', 'name']);

        return Inertia::render('profile/colleague', [
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    public function storeRoles(Request $request)
    {
        abort_unless(auth()->user()->hasRole('teamleader'), 403);

        $correctRoleIds = Role::whereIn('name', ['teamleader', 'colleague'])
            ->pluck('id')
            ->toArray();

        $validated = $request->validate([
            'role_ids' => ['required', 'array'],
            'role_ids.*' => ['required', 'integer', 'in:'.implode(',', $correctRoleIds)],
        ]);

        foreach ($validated['role_ids'] as $userId => $roleId) {
            if ((int) $userId === (int) auth()->id()) {
                continue;
            }

            $user = User::role(['teamleader', 'colleague'])
                ->find($userId);

            if ($user) {
                $role = Role::findById($roleId, 'web');
                $user->syncRoles([$role]);
            }
        }

        return redirect()->route('colleague');
    }

    public function createColleagues(Request $request)
    {
        abort_unless(auth()->user()->hasRole('teamleader'), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        ]);

        $temporaryPassword = Str::random(16);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($temporaryPassword),
        ]);

        $user->assignRole('colleague');

        return redirect()
            ->route('colleague')
            ->with('temporaryPassword', $temporaryPassword);
    }

    public function updateColleague(Request $request, User $user)
    {
        abort_unless(auth()->user()->hasRole('teamleader'), 403);
        abort_if($user->id === auth()->id(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
        ]);

        abort_unless($user->hasAnyRole(['teamleader', 'colleague']), 404);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        return redirect()->route('colleague');
    }

    public function destroyColleague(User $user)
    {
        abort_unless(auth()->user()->hasRole('teamleader'), 403);
        abort_if($user->id === auth()->id(), 403);

        abort_unless($user->hasAnyRole(['teamleader', 'colleague']), 404);

        $user->delete();

        return redirect()->route('colleague');
    }
}
