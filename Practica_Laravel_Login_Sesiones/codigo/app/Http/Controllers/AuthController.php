<?php

namespace App\Http\Controllers;

use App\Models\Token;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Muestra el formulario de login.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Inicia sesión: comprueba la contraseña, crea un token y lo guarda
     * en la sesión junto con el nombre del usuario.
     */
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withErrors(['email' => 'Credenciales inválidas.'])
                ->onlyInput('email');
        }

        $token = Str::random(64);

        Token::query()->create([
            'user_id' => $user->id,
            'token' => $token,
        ]);

        // Datos permanentes de la sesión
        session(['token' => $token, 'name' => $user->name]);

        return redirect()->route('home');
    }

    /**
     * Muestra el formulario para crear cuenta.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Crea un usuario nuevo con la contraseña cifrada.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('login')
            ->with('status', 'Cuenta creada correctamente. Ya puedes iniciar sesión.');
    }

    /**
     * Cierra la sesión: borra el token, invalida la sesión y redirige al login.
     */
    public function logout(Request $request): RedirectResponse
    {
        if ($token = $request->session()->get('token')) {
            Token::query()->where('token', $token)->delete();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
