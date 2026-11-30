<?php

use App\Http\Controllers\Admin\AuthController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');
Route::redirect('/admin', '/admin/nodos');

Route::get('/admin/login', [AuthController::class, 'form']);
Route::post('/admin/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});
