<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::view('/', 'welcome');

Route::get('/post', [PostController::class, 'index']);
Route::get('/read', [PostController::class, 'read']);
Route::get('/greet/{name}', [PostController::class, 'greet']);
// Route::get('/payroll', [HumanResourcePayrollController::class, 'payroll']);
// Route::get('/calculate', [HumanResourcePayrollController::class, 'calculate']);
