<?php

use App\Http\Controllers\FilmController;
use App\Http\Controllers\FilmSessionController;
use App\Http\Controllers\HallController;
use App\Http\Controllers\SeatController;
use App\Http\Controllers\ReserveController;
use App\Http\Controllers\UserController;
use App\Livewire\Client\Hall;
use App\Livewire\Client\Payment;
use App\Livewire\Client\Ticket;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;


// Маршруты аутентификации
Auth::routes(['register' => false]);

// Главная страница
Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/index', function () {
    return view('index');
})->name('index');

Route::get('/hall/{sessionId}', Hall::class)->name('hall');
Route::get('/payment', Payment::class)->name('payment');
Route::get('/ticket', Ticket::class)->name('ticket');

// Маршруты для админ-панели
Route::middleware(['auth'])->group(function () {
    // Страница настроек
    Route::get('/settings', [HallController::class, 'showSettingsPage'])->name('settings');
    
    // API маршруты для залов (для AJAX)
    Route::prefix('halls')->group(function () {
        Route::post('/', [HallController::class, 'store'])->name('halls.store');
        Route::delete('/{hall}', [HallController::class, 'destroy'])->name('halls.destroy');
        Route::put('/{hall}', [HallController::class, 'update'])->name('halls.update');
        
        // Для получения информации о залах (если нужен отдельный API)
        Route::get('/', [HallController::class, 'index'])->name('halls.index');
        Route::get('/{hall}', [HallController::class, 'show'])->name('halls.show');
        Route::get('/{hall}/layout', [HallController::class, 'seatingLayout'])->name('halls.layout');
    });
});