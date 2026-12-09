<?php

namespace App\Http\Controllers;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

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
}
