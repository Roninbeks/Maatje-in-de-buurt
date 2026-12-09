<?php

namespace App\Http\Controllers;

use App\Models\Hobby;
use App\Models\Participant;
use App\Models\Region;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class RegistrationController extends Controller
{
    public function details(Request $request): Response
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $hobbies = Hobby::all();
        $regions = Region::query()->orderBy('name')->get();

        return Inertia::render('auth/RegisterDetails', [
            'name' => $user->name,
            'email' => $user->email,
            'hobbies' => $hobbies,
            'regions' => $regions,
        ]);
    }

    public function complete(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $validated = $request->validate([
            'hobbies' => ['required', 'array', 'min:1'],
            'hobbies.*' => ['required', 'integer', 'distinct', 'exists:hobbies,id'],
            'region_id' => ['required', 'integer', 'exists:regions,id'],
        ]);

        DB::transaction(function () use ($user, $validated): void {
            $participant = Participant::firstOrCreate(['user_id' => $user->id]);
            $participant->update([
                'region_id' => $validated['region_id'],
            ]);
            $participant->hobbies()->sync($validated['hobbies']);
        });

        return redirect()->route('dashboard');
    }
}
