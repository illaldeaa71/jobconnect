<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // ─── Afficher le formulaire de connexion ──────────────────────────────────
    public function showLogin()
    {
        return view('auth.login');
    }

    // ─── Traiter la connexion ─────────────────────────────────────────────────
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return match(Auth::user()->role) {
                'admin'     => redirect()->route('admin.dashboard'),
                'recruteur' => redirect()->route('recruteur.dashboard'),
                default     => redirect()->route('offres.index'),
            };
        }

        return back()
            ->withErrors(['email' => 'Email ou mot de passe incorrect.'])
            ->onlyInput('email');
    }

    // ─── Afficher le formulaire d'inscription ─────────────────────────────────
    public function showRegister()
    {
        return view('auth.register');
    }

    // ─── Traiter l'inscription ────────────────────────────────────────────────
  public function register(Request $request)
{
    $validated = $request->validate([
        'name'       => ['required', 'string', 'max:255'],
        'email'      => ['required', 'email', 'unique:users'],
        'password'   => ['required', 'confirmed', Password::min(8)],
        'role'       => ['required', 'in:candidat,recruteur'],
        'telephone'  => ['nullable', 'string', 'max:20'],
        'ville'      => ['nullable', 'string', 'max:100'],
        'entreprise' => ['nullable', 'string', 'max:255', 'required_if:role,recruteur'],
    ]);

    $user = User::create([
        'name'       => $validated['name'],
        'email'      => $validated['email'],
        'password'   => Hash::make($validated['password']),

        // ✅ protection finale
        'role' => in_array($validated['role'], ['candidat', 'recruteur'])
            ? $validated['role']
            : 'candidat',

        'telephone'  => $validated['telephone'] ?? null,
        'ville'      => $validated['ville'] ?? null,
        'entreprise' => $validated['entreprise'] ?? null,
    ]);

    Auth::login($user);

    return $user->role === 'recruteur'
        ? redirect()->route('recruteur.dashboard')->with('success', 'Bienvenue recruteur !')
        : redirect()->route('offres.index')->with('success', 'Bienvenue candidat !');
}

    // ─── Déconnexion ──────────────────────────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Vous avez été déconnecté.');
    }
}
