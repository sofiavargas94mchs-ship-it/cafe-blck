<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    // Muestra el formulario de login
    public function showLogin(): View
    {
        return view('auth.login');
    }

    // Procesa el formulario
    public function login(Request $request): RedirectResponse
    {
        // 1. VALIDACIÓN: nunca se confía en lo que envía el navegador
        $credenciales = $request->validate([
            'email'    => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'El correo es obligatorio.',
            'email.email'       => 'Escribe un correo válido.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        // 2. AUTENTICACIÓN: se agrega "activo => true" para bloquear usuarios desactivados
        $recordar = $request->boolean('recordar');

        if (Auth::attempt(
            [
                'email'    => $credenciales['email'],
                'password' => $credenciales['password'],
                'activo'   => true,
            ],
            $recordar
        )) {
            // 3. SEGURIDAD DE SESIÓN: se genera un ID nuevo al iniciar sesión
            //    Evita el ataque "session fixation" (que alguien te imponga un ID de sesión)
            $request->session()->regenerate();

            // 4. Registro del último acceso (sirve para auditoría)
            $request->user()->forceFill(['ultimo_acceso' => now()])->save();

            return redirect()->intended(route('dashboard'));
        }

        // Mensaje GENÉRICO: no revela si el correo existe o si la clave falló.
        // Así un atacante no puede averiguar qué correos están registrados.
        return back()
            ->withErrors(['email' => 'Credenciales incorrectas o usuario inactivo.'])
            ->onlyInput('email'); // Conserva el correo escrito, nunca la clave
    }

    // Cierra la sesión
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        // Invalida la sesión actual y renueva el token CSRF
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}