<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('role') || empty(session('role'))) {
            return redirect()
                ->route('login')
                ->withErrors(['auth' => 'Brak uprawnień. Zaloguj się, aby uzyskać dostęp do kalkulatora.']);
        }

        return $next($request);
    }
}
