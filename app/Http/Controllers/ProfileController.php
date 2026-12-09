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

        return Inertia::render('profile/colleague', [
            'users' => $users,
        ]);
    }

    public function storeRoles(Request $request)
    {
        $request->validate([
            'role_ids' => ['required', 'array'],
            'role_ids.*' => ['required', 'integer', 'in:1,2'],
        ]);

        foreach ($request->role_ids as $userId => $roleId) {
            User::where('id', $userId)
                ->update(['role_id' => $roleId]);
        }

        return redirect()->route('colleague');
    }

    public function storeColleagues(Request $request)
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
}
