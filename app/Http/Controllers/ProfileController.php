<?php

namespace App\Http\Controllers;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class ProfileController extends Controller
{
    public function showColleague()
    {
        $users = User::all();
        $roles = Role::all();

        return Inertia::render('profile/Colleague', compact('users', 'roles'));
    }

    public function storeRoles(Request $request)
    {
        foreach ($request->role_ids as $user_id => $role_id) {
            $user = User::find($user_id);

            if ($user) {
                $user->role_id = $role_id;
                $user->save();
            }
        }

        return Redirect::route('showAccounts');
    }
}
