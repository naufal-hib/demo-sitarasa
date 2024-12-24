<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Token;
use App\Models\Village;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $villages = Village::all();
        return view('auth.register', [
            'villages' => $villages,
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:255', 'alpha_dash', 'unique:' . User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'group_id' => ['required', 'exists:groups,id'],
            'village_id' => ['required', 'exists:villages,id'],
            'token' => ['required', 'string']
        ]);

        // VALIDASI TOKEN
        $token = Token::where('token', $request->token)->first();
        if (!$token) {
            return redirect()->back()->withErrors(['token' => 'Token tidak valid.'])->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'village_id' => $request->village_id,
            'group_id' => $request->group_id
        ]);

        // Tambahkan role 'user' ke user baru
        $user->addRole('user');

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
