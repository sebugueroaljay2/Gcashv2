<?php

use App\Http\Controllers\GcashViewController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\SocialController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/auth/{provider}/redirect', [SocialController::class, 'redirect'])
    ->where('provider', 'google');
Route::get('/auth/{provider}/callback', [SocialController::class, 'callback'])
    ->where('provider', 'google');



Route::get('/', function () {
    return redirect()->guest('login');
});


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('/gcash/transactions', [GcashViewController::class, 'index'])->name('gcash.transactions');
    Route::get('/dashboard', [IncomeController::class, 'index'])->name('gcash.dashboard');
});
