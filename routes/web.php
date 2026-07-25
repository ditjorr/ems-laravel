<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DepartmentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect ke dashboard jika sudah login,
// jika belum login diarahkan ke halaman login
Route::get('/', function () {
    return redirect()->route('dashboard');
});

/// Semua route di bawah ini hanya bisa diakses setelah login
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'index'])
        ->name('dashboard');

    // Employee CRUD
    Route::resource('employees', EmployeeController::class);

    // Department CRUD
    Route::resource('departments', DepartmentController::class);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route authentication bawaan Breeze
require __DIR__ . '/auth.php';
