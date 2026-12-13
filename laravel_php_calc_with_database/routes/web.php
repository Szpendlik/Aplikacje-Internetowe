<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalcController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Przekierowanie ze strony głównej do kalkulatora
Route::get('/', function () {
    return redirect()->route('calc.index');
});

// Trasy publiczne uwierzytelniania (logowanie / wylogowanie)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Trasy chronione przez Middleware (odpowiednik dawnego check.php)
Route::middleware(['check.role'])->group(function () {
    Route::get('/calc', [CalcController::class, 'index'])->name('calc.index');
    Route::post('/calc', [CalcController::class, 'calculate'])->name('calc.calculate');
    Route::delete('/calc/{calculation}', [CalcController::class, 'destroy'])->name('calc.destroy');
    Route::delete('/calc', [CalcController::class, 'clear'])->name('calc.clear');
});
