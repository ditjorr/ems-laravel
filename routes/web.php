<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EmployeeController;

Route::get('/', [HomeController::class, 'index']);

Route::get('/employees', [EmployeeController::class, 'index']);
