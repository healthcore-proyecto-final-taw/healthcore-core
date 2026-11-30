<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ExpedienteController;
use App\Http\Controllers\Api\MedicamentoController;
use App\Http\Controllers\Api\NodoController;
use App\Http\Controllers\Api\PacienteController;
use App\Http\Controllers\Api\RecargaController;
use App\Http\Controllers\Api\RecetaController;
use Illuminate\Support\Facades\Route;

Route::middleware('nodo')->group(function () {
    Route::get('/nodos/me', [NodoController::class, 'me']);

    // centro clinico
    Route::middleware('tipo:clinico')->group(function () {
        Route::post('/auth/medicos/login', [AuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/pacientes', [PacienteController::class, 'buscar']);
            Route::post('/pacientes', [PacienteController::class, 'store']);
            Route::get('/pacientes/{id}/expedientes', [PacienteController::class, 'expedientes']);
            Route::post('/pacientes/{id}/recargas', [RecargaController::class, 'store']);
            Route::post('/expedientes', [ExpedienteController::class, 'store']);
            Route::get('/medicamentos', [MedicamentoController::class, 'index']);
            Route::post('/recetas', [RecetaController::class, 'store']);
        });
    });

    // dispensador
    Route::middleware('tipo:dispensador')->group(function () {
        Route::get('/recetas/{folio}', [RecetaController::class, 'show']);
        Route::post('/recetas/{folio}/surtir', [RecetaController::class, 'surtir']);
    });
});
