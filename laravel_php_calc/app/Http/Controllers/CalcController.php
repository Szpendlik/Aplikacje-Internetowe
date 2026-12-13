<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalcController extends Controller
{
    public function index()
    {
        $role = session('role');
        return view('calc', compact('role'));
    }

    public function calculate(Request $request)
    {
        $role = session('role');

        if ($request->has('value') && is_string($request->value)) {
            $request->merge([
                'value' => str_replace(',', '.', trim($request->value))
            ]);
        }

        $request->validate([
            'value'     => 'required|numeric|min:0',
            'unit_from' => 'required|in:kmh,ms,mph,kn,fts,kms',
            'unit_to'   => 'required|in:kmh,ms,mph,kn,fts,kms',
        ], [
            'value.required' => 'Nie podano wartości prędkości',
            'value.numeric'  => 'Podana wartość prędkości nie jest liczbą',
            'value.min'      => 'Prędkość nie może być wartością ujemną',
            'unit_from.required' => 'Wybierz jednostkę początkową',
            'unit_to.required'   => 'Wybierz jednostkę docelową',
        ]);

        $value = (float) $request->input('value');
        $unit_from = $request->input('unit_from');
        $unit_to = $request->input('unit_to');

        $special_units = ['kn', 'kms'];
        if ($role !== 'admin' && (in_array($unit_from, $special_units) || in_array($unit_to, $special_units))) {
            return back()
                ->withInput()
                ->withErrors([
                    'perm' => 'Tylko administrator może przeliczać jednostki specjalne (węzły morskie [kn] oraz km/s)! Zaloguj się na konto administratora.'
                ]);
        }

        switch ($unit_from) {
            case 'kmh':
                $meters_per_sec = $value / 3.6;
                break;
            case 'ms':
                $meters_per_sec = $value;
                break;
            case 'mph':
                $meters_per_sec = $value * 0.44704;
                break;
            case 'kn':
                $meters_per_sec = $value * (1852 / 3600);
                break;
            case 'fts':
                $meters_per_sec = $value * 0.3048;
                break;
            case 'kms':
                $meters_per_sec = $value * 1000;
                break;
            default:
                $meters_per_sec = $value;
                break;
        }

        switch ($unit_to) {
            case 'kmh':
                $result_val = $meters_per_sec * 3.6;
                break;
            case 'ms':
                $result_val = $meters_per_sec;
                break;
            case 'mph':
                $result_val = $meters_per_sec / 0.44704;
                break;
            case 'kn':
                $result_val = $meters_per_sec / (1852 / 3600);
                break;
            case 'fts':
                $result_val = $meters_per_sec / 0.3048;
                break;
            case 'kms':
                $result_val = $meters_per_sec / 1000;
                break;
            default:
                $result_val = $meters_per_sec;
                break;
        }

        $unit_names = [
            'kmh' => 'km/h',
            'ms'  => 'm/s',
            'mph' => 'mph',
            'kn'  => 'kn (węzły)',
            'fts' => 'ft/s',
            'kms' => 'km/s',
        ];

        $from_label = $unit_names[$unit_from] ?? $unit_from;
        $to_label = $unit_names[$unit_to] ?? $unit_to;
        $rounded = round($result_val, 4);

        $result = $value . ' ' . $from_label . ' = ' . $rounded . ' ' . $to_label;

        return view('calc', [
            'role'      => $role,
            'result'    => $result,
            'value'     => $value,
            'unit_from' => $unit_from,
            'unit_to'   => $unit_to,
        ]);
    }
}
