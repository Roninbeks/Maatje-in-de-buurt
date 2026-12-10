<?php

namespace App\Http\Controllers;

use App\Models\Hobby;
use App\Models\Participant;
use App\Models\Region;
use App\Models\User;
use Carbon\Carbon;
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
            'phone_number' => [
                'required',
                'string',
                'max:25',
                'regex:/^(?:0[1-9]|(?:\+31|0031)[ .()-]?[1-9])(?:[ .()-]?[0-9]){8}$/',
            ],
            'birth_date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'address' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'hobbies' => ['required', 'array', 'min:1'],
            'hobbies.*' => ['required', 'integer', 'distinct', 'exists:hobbies,id'],
            'region_id' => ['required', 'integer', 'exists:regions,id'],
        ], [
            'phone_number.regex' => 'Vul een geldig Nederlands telefoonnummer in, bijvoorbeeld 06 12345678 of +31 6 12345678.',
        ]);

        $age = Carbon::parse($validated['birth_date'])->age;

        DB::transaction(function () use ($user, $validated, $age): void {
            $participant = Participant::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'phone_number' => $validated['phone_number'],
                    'age' => $age,
                    'address' => $validated['address'],
                    'description' => $validated['description'] ?? null,
                    'region_id' => $validated['region_id'],
                ]
            );
            $participant->hobbies()->sync($validated['hobbies']);
        });

        return redirect()->route('dashboard');
    }
}
