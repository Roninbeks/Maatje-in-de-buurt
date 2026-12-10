<?php

namespace App\Http\Controllers;

use App\Models\Hobby;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function show(): Response
    {
        $user = auth()->user();

        $participant = $user->participant;

        return Inertia::render('Profile', [
            'role' => $user->role?->name,
            'hobbies' => Hobby::query()
                ->orderBy('name')
                ->get(['id', 'name']),

            'selectedHobbyIds' => $participant
                ? $participant->hobbies()
                    ->pluck('hobbies.id')
                    ->map(fn ($id) => (int) $id)
                    ->toArray()
                : [],

            'hasParticipant' => $participant !== null,
        ]);
    }

    public function updateHobbies(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hobbies' => ['present', 'array'],
            'hobbies.*' => [
                'integer',
                'distinct',
                'exists:hobbies,id',
            ],
        ]);

        $participant = $request->user()->participant;

        if (! $participant) {
            return back()->withErrors([
                'hobbies' => 'Er is geen deelnemersprofiel gekoppeld aan je account.',
            ]);
        }

        $participant->hobbies()->sync($validated['hobbies']);

        return back()->with('success', "Je hobby's zijn bijgewerkt!");
    }
}
