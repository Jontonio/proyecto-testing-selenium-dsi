<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function showLoginForm()
    {
        // retorna la vista login
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // obtiene los datos
        $credentials = $request->only('email', 'password');

        // verifica las credenciales
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        // retorna los datos si hay error
        return back()->withErrors([
            'email' => 'Credenciales incorrectas.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        // cerrar sesión
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // redirige la sesión
        return redirect('/login');
    }


    public function showRegisterForm()
    {
        // muestra el formulario register
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // valida los datos de registro
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // crea al usuario
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // inicia sesión despues del registro
        Auth::login($user);

        return redirect('/dashboard');
    }
}
