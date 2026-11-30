<?php

use App\Http\Controllers\Admin\AuditoriaController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\MedicamentoController;
use App\Http\Controllers\Admin\MedicoController;
use App\Http\Controllers\Admin\NodoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');
Route::redirect('/admin', '/admin/nodos');

Route::get('/admin/login', [AuthController::class, 'form']);
Route::post('/admin/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/nodos', [NodoController::class, 'index']);
    Route::post('/nodos', [NodoController::class, 'store']);
    Route::post('/nodos/{nodo}/revocar', [NodoController::class, 'revocar']);

    Route::get('/medicos', [MedicoController::class, 'index']);
    Route::post('/medicos', [MedicoController::class, 'store']);
    Route::post('/medicos/{medico}/estado', [MedicoController::class, 'cambiarEstado']);

    Route::get('/medicamentos', [MedicamentoController::class, 'index']);
    Route::post('/medicamentos', [MedicamentoController::class, 'store']);
    Route::put('/medicamentos/{medicamento}', [MedicamentoController::class, 'update']);

    Route::get('/auditoria', [AuditoriaController::class, 'index']);
});
