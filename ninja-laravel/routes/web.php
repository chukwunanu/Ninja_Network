<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NinjaController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('guest')->controller(AuthController::class)->group(function() {
    Route::get('/login', 'showLogin')->name('show.login');
    Route::get('/register', 'showRegister')->name('show.register');
    Route::post('/login', 'login')->name('login');
    Route::post('/register', 'register')->name('register');
});

Route::middleware('auth')->controller(NinjaController::class)->group(function() {
    Route::get('/premium', 'index' )->name('premium.index');
    Route::get('/premium/create', 'create')->name('premium.create');
    Route::get('/premium/{ninja}', 'show')->name('premium.show');
    Route::post('/premium', 'store')->name('premium.store');
    Route::delete('/premium/{ninja}', 'destroy')->name('premium.destroy');
});
