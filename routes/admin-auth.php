<?php

use Illuminate\Support\Facades\Route;

// Guest admin routes (login, register)
Route::prefix('admin')->middleware('guest:admin')->group(function () {
    
    Route::get('register', [RegisteredUserController::class, 'create'])->name('admin.register');
    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [LoginController::class, 'create'])->name('admin.login');
    Route::post('login', [LoginController::class, 'store']);
});

// Authenticated admin routes
Route::prefix('admin')->middleware('auth:admin')->group(function () {
    
    Route::get('dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::post('logout', [LoginController::class, 'destroy'])->name('admin.logout');
});