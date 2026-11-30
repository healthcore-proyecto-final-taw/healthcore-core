<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    public function buscar(Request $request)
    {
        $request->validate(['curp' => 'required']);

        $paciente = Paciente::where('curp', strtoupper($request->curp))->first();
        if (!$paciente) {
            return response()->json(['error' => 'Paciente no encontrado'], 404);
        }

        return $paciente;
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string',
            'curp' => 'required|string|size:18|unique:pacientes,curp',
            'fecha_nacimiento' => 'required|date',
            'cobertura' => 'nullable|numeric|min:0',
        ]);
        $datos['curp'] = strtoupper($datos['curp']);
        $datos['cobertura'] = $datos['cobertura'] ?? 0;

        return response()->json(Paciente::create($datos), 201);
    }

    public function expedientes($id)
    {
        $paciente = Paciente::find($id);
        if (!$paciente) {
            return response()->json(['error' => 'Paciente no encontrado'], 404);
        }

        return $paciente->expedientes()->with('medico:id,nombre')->latest()->get();
    }
}
