<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Wyświetla formularz logowania.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('calc.index');
        }

        return view('security.login');
    }

    /**
     * Obsługuje proces uwierzytelniania na podstawie tabeli users w bazie danych.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'pass'  => 'required|string',
        ], [
            'login.required' => 'Nie podano loginu',
            'pass.required'  => 'Nie podano hasła',
        ]);

        if (Auth::attempt([
            'login'    => $credentials['login'],
            'password' => $credentials['pass'],
        ])) {
            $request->session()->regenerate();

            return redirect()->route('calc.index');
        }

        return back()
            ->withInput($request->only('login'))
            ->withErrors(['login' => 'Niepoprawny login lub hasło']);
    }

    /**
     * Wylogowuje użytkownika i unieważnia sesję.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
