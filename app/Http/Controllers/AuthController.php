<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();
            
            // Asegura que el usuario es del tipo correcto
            if ($user instanceof User) {
                if ($user->isAdmin()) {
                    return redirect()->route('admin.doctores');
                } elseif ($user->isPaciente()) {
                    return redirect()->route('paciente.dashboard');
                }
            }
        }

        throw ValidationException::withMessages([
            'email' => ['Las credenciales no coinciden.']
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}