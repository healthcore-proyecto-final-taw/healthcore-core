<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medicamento;

class MedicamentoController extends Controller
{
    public function index()
    {
        return Medicamento::orderBy('clave')->get(['id', 'clave', 'nombre', 'controlado', 'precio']);
    }
}
