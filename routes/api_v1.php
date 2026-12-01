<?php


use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;



// Route::post('/payroll/calculate', [HumanResourcePayrollController::class, 'calculate']);
// Route::post('/payroll', [HumanResourcePayrollController::class, 'payroll']);
Route::get('products/stats', [ProductsController::class, 'stats']);
Route::get('products/category-stats', [ProductsController::class, 'categoryStats']);
Route::get('products/highlights', [ProductsController::class, 'highlights']);
Route::get('products/page={page}', [ProductsController::class, 'index'])->whereNumber('page');
Route::apiResource('products', ProductsController::class);
Route::apiResource('categories', CategoryController::class);
Route::apiResource('posts', PostController::class);
