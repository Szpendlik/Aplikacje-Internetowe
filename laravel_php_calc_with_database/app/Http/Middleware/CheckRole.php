<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Sprawdza, czy użytkownik jest zalogowany w bazie danych (Auth::check()).
     * Odpowiednik dotychczasowego pliku check.php.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()
                ->route('login')
                ->withErrors(['auth' => 'Brak uprawnień. Zaloguj się, aby uzyskać dostęp do kalkulatora.']);
        }

        return $next($request);
    }
}
