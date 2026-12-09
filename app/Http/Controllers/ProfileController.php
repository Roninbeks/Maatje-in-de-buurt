<?php

namespace App\Http\Controllers;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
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

        $user = new User();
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
