<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function authenticate(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'role' => ['required', 'in:client,caissier'],
        ]);

        $user = User::where('email', $request->email)
                    ->where('role', $request->role)
                    ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();

            if ($user->role === 'client') {
                return redirect()->intended('/home');
            } elseif ($user->role === 'caissier') {
                return redirect()->intended('/caissier/home');
            }
        }

        return back()->withErrors([
            'email' => 'Email ou password incorrect pour ce rôle!',
        ])->onlyInput('email');
    }
}
