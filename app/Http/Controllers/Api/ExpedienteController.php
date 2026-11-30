<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Expediente;
use Illuminate\Http\Request;

class ExpedienteController extends Controller
{
    public function store(Request $request)
    {
        $datos = $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'motivo' => 'required|string',
            'diagnostico' => 'required|string',
            'notas' => 'nullable|string',
        ]);
        $datos['medico_id'] = $request->user()->id;
        $datos['nodo_id'] = $request->attributes->get('nodo')->id;

        return response()->json(Expediente::create($datos), 201);
    }
}
