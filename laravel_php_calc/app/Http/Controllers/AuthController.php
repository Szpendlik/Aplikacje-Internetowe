<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    /**
     * Wyświetla formularz logowania.
     */
    public function showLoginForm()
    {
        // Jeśli użytkownik jest już zalogowany, przekieruj od razu do kalkulatora
        if (session()->has('role')) {
            return redirect()->route('calc.index');
        }

        return view('security.login');
    }

    /**
     * Obsługuje proces uwierzytelniania.
     */
    public function login(Request $request)
    {
        // 1. Walidacja danych formularza
        $request->validate([
            'login' => 'required',
            'pass' => 'required',
        ], [
            'login.required' => 'Nie podano loginu',
            'pass.required' => 'Nie podano hasła',
        ]);

        $login = $request->input('login');
        $pass = $request->input('pass');

        // 2. Konta testowe (zgodnie z zadaniem php_02_ochrona_dostepu)
        if ($login === 'admin' && $pass === 'admin') {
            session(['role' => 'admin']);
            return redirect()->route('calc.index');
        }

        if ($login === 'user' && $pass === 'user') {
            session(['role' => 'user']);
            return redirect()->route('calc.index');
        }

        // Błąd uwierzytelnienia
        return back()
            ->withInput($request->only('login'))
            ->withErrors(['login' => 'Niepoprawny login lub hasło']);
    }

    /**
     * Wylogowuje użytkownika i czyści sesję.
     */
    public function logout()
    {
        session()->forget('role');
        session()->flush();

        return redirect()->route('login');
    }
}
