<?php

namespace App\Http\Controllers;

use App\Actions\Fortify\CreateNewUser;
use App\Models\Hobby;
use App\Models\User;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;

class RegistrationController extends Controller
{
    public function register(Request $request)
    {
        $registration = $request->session()->get('registration');

        return Inertia::render('auth/Register', [
            'name' => is_array($registration) ? $registration['name'] : '',
            'email' => is_array($registration) ? $registration['email'] : '',
        ]);
    }

    public function details(Request $request)
    {
        $registration = $request->session()->get('registration');

        if (! is_array($registration)) {
            return redirect()->route('register');
        }

        $hobbies = Hobby::all();

        return Inertia::render('auth/RegisterDetails', [
            'name' => $registration['name'],
            'email' => $registration['email'],
            'hobbies' => $hobbies,
        ]);
    }

    public function next(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'password' => ['required', 'string', Password::default(), 'confirmed'],
        ]);

        $request->session()->put('registration', [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'password_confirmation' => $validated['password'],
        ]);

        return redirect()->route('register.details');
    }

    public function complete(Request $request, CreateNewUser $createNewUser)
    {
        $registration = $request->session()->get('registration');

        if (! is_array($registration)) {
            return redirect()->route('register');
        }

        $validated = $request->validate([
            'hobby_id' => ['required', 'integer', Rule::exists('hobbies', 'id')],
        ]);

        $registration['hobby_id'] = $validated['hobby_id'];

        $request->session()->put('registration', $registration);

        $user = $createNewUser->create($registration);

        $participant = Participant::create(['user_id' => $user->id]);
        $participant->hobbies()->attach($validated['hobby_id']);

        Auth::guard('web')->login($user);
        $request->session()->forget('registration');
        $request->session()->regenerate();

        return redirect('/');
    }
}
