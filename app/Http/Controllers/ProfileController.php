<?php

namespace App\Http\Controllers;

use App\Models\Hobby;
use App\Models\Region;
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

            'regions' => Region::query()
                ->orderBy('name')
                ->get(['id', 'name']),

            'selectedRegionId' => $participant
                ? $participant->region_id
                : null,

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

    public function updateRegion(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'region_id' => ['required', 'integer', 'exists:regions,id'],
        ]);

        $participant = $request->user()->participant;

        if (! $participant) {
            return back()->withErrors([
                'region_id' => 'Er is geen deelnemersprofiel gekoppeld aan je account.',
            ]);
        }

        $participant->update([
            'region_id' => $validated['region_id'],
        ]);

        return back()->with('success', 'Je regio is bijgewerkt!');
    }
}
