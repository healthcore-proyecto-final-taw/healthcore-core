<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use App\Models\Recarga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecargaController extends Controller
{
    public function store(Request $request, $id)
    {
        $key = $request->header('Idempotency-Key');
        if (!$key) {
            return response()->json(['error' => 'Falta el header Idempotency-Key'], 422);
        }
        $request->validate(['monto' => 'required|numeric|min:1']);

        return DB::transaction(function () use ($request, $id, $key) {
            $paciente = Paciente::where('id', $id)->lockForUpdate()->first();
            if (!$paciente) {
                return response()->json(['error' => 'Paciente no encontrado'], 404);
            }

            $previa = Recarga::where('idempotency_key', $key)->first();
            if ($previa) {
                if ($previa->paciente_id != $paciente->id || $previa->monto != $request->monto) {
                    return response()->json(['error' => 'Idempotency-Key repetida con otros datos'], 409);
                }
                return ['recarga' => $previa, 'cobertura' => $paciente->cobertura];
            }

            $recarga = Recarga::create([
                'paciente_id' => $paciente->id,
                'monto' => $request->monto,
                'nodo_id' => $request->attributes->get('nodo')->id,
                'idempotency_key' => $key,
            ]);

            $paciente->cobertura += $request->monto;
            $paciente->save();

            return response()->json(['recarga' => $recarga, 'cobertura' => $paciente->cobertura], 201);
        });
    }
}
