<?php

namespace App\Http\Controllers;

use App\Models\Calculation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalcController extends Controller
{
    private const UNIT_NAMES = [
        'kmh' => 'km/h',
        'ms'  => 'm/s',
        'mph' => 'mph',
        'kn'  => 'kn (węzły)',
        'fts' => 'ft/s',
        'kms' => 'km/s',
    ];

    private const TO_MPS_FACTOR = [
        'kmh' => 1 / 3.6,
        'ms'  => 1.0,
        'mph' => 0.44704,
        'kn'  => 1852 / 3600,
        'fts' => 0.3048,
        'kms' => 1000.0,
    ];

    /**
     * Wyświetla formularz kalkulatora wraz z historią działań z bazy danych.
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $isAdmin = $user->isAdmin();

        // Administrator widzi działania wszystkich osób; zwykły użytkownik tylko swoje
        $calculations = $isAdmin
            ? Calculation::with('user')->latest()->get()
            : $user->calculations()->latest()->get();

        $usersStats = $isAdmin
            ? User::withCount('calculations')->orderBy('id')->get()
            : collect();

        return view('calc', [
            'user'         => $user,
            'role'         => $user->role,
            'calculations' => $calculations,
            'usersStats'   => $usersStats,
        ]);
    }

    /**
     * Przelicza jednostki prędkości, sprawdza uprawnienia roli i zapisuje działanie w bazie.
     */
    public function calculate(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        // Zamiana przecinka na kropkę przed walidacją
        if ($request->has('value') && is_string($request->value)) {
            $request->merge([
                'value' => str_replace(',', '.', trim($request->value)),
            ]);
        }

        $validated = $request->validate([
            'value'     => 'required|numeric|min:0',
            'unit_from' => 'required|in:kmh,ms,mph,kn,fts,kms',
            'unit_to'   => 'required|in:kmh,ms,mph,kn,fts,kms',
        ], [
            'value.required'     => 'Nie podano wartości prędkości',
            'value.numeric'      => 'Podana wartość prędkości nie jest liczbą',
            'value.min'          => 'Prędkość nie może być wartością ujemną',
            'unit_from.required' => 'Wybierz jednostkę początkową',
            'unit_to.required'   => 'Wybierz jednostkę docelową',
        ]);

        $value = (float) $validated['value'];
        $unitFrom = $validated['unit_from'];
        $unitTo = $validated['unit_to'];

        // Ochrona zasobów wg ról: jednostki specjalne tylko dla administratora
        $specialUnits = ['kn', 'kms'];
        if (!$user->isAdmin() && (in_array($unitFrom, $specialUnits, true) || in_array($unitTo, $specialUnits, true))) {
            return redirect()
                ->to(route('calc.index') . '#calc')
                ->withInput()
                ->withErrors([
                    'perm' => 'Tylko administrator może przeliczać jednostki specjalne (węzły morskie [kn] oraz km/s)! Zaloguj się na konto administratora.',
                ]);
        }

        // Przeliczenie przez jednostkę bazową m/s
        $metersPerSec = $value * self::TO_MPS_FACTOR[$unitFrom];
        $resultVal = $metersPerSec / self::TO_MPS_FACTOR[$unitTo];
        $rounded = round($resultVal, 4);

        $fromLabel = self::UNIT_NAMES[$unitFrom] ?? $unitFrom;
        $toLabel = self::UNIT_NAMES[$unitTo] ?? $unitTo;
        $formattedResult = $value . ' ' . $fromLabel . ' = ' . $rounded . ' ' . $toLabel;

        // Zapis działania użytkownika do bazy danych
        $user->calculations()->create([
            'input_value'      => $value,
            'unit_from'        => $unitFrom,
            'unit_to'          => $unitTo,
            'result_value'     => $rounded,
            'formatted_result' => $formattedResult,
        ]);

        return redirect()
            ->to(route('calc.index') . '#calc')
            ->withInput()
            ->with('result', $formattedResult);
    }

    /**
     * Usuwa pojedynczy wpis z historii działań.
     */
    public function destroy(Calculation $calculation)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isAdmin() && $calculation->user_id !== $user->id) {
            abort(403, 'Brak uprawnień do usunięcia tego wpisu.');
        }

        $calculation->delete();

        return redirect()
            ->to(route('calc.index') . '#history')
            ->with('status', 'Usunięto wpis z historii działań.');
    }

    /**
     * Czyści historię działań (administrator czyści całą, użytkownik tylko własną).
     */
    public function clear()
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isAdmin()) {
            Calculation::query()->delete();
        } else {
            $user->calculations()->delete();
        }

        return redirect()
            ->to(route('calc.index') . '#history')
            ->with('status', 'Historia działań została wyczyszczona.');
    }
}
