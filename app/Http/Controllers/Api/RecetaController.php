<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Consumo;
use App\Models\Medicamento;
use App\Models\Paciente;
use App\Models\Receta;
use App\Services\FirmaReceta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RecetaController extends Controller
{
    public function store(Request $request)
    {
        // el clinico manda items con medicamento_id, se pasan a claves
        if ($request->has('items') && !$request->has('medicamentos')) {
            $request->merge(['medicamentos' => collect($request->items)->map(fn ($i) => [
                'clave' => Medicamento::where('id', $i['medicamento_id'] ?? 0)->value('clave'),
                'cantidad' => $i['cantidad'] ?? null,
            ])->all()]);
        }

        $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'expediente_id' => 'nullable|exists:expedientes,id',
            'medicamentos' => 'required|array|min:1',
            'medicamentos.*.clave' => 'required|exists:medicamentos,clave',
            'medicamentos.*.cantidad' => 'required|integer|min:1',
        ]);

        $receta = DB::transaction(function () use ($request) {
            $receta = Receta::create([
                'folio' => 'RX-' . strtoupper(Str::random(8)),
                'paciente_id' => $request->paciente_id,
                'medico_id' => $request->user()->id,
                'expediente_id' => $request->expediente_id,
                'estado' => 'vigente',
                'firma' => '',
                'vence_en' => now()->addDays(30)->startOfSecond(),
            ]);

            foreach ($request->medicamentos as $m) {
                $receta->items()->create([
                    'medicamento_id' => Medicamento::where('clave', $m['clave'])->value('id'),
                    'cantidad' => $m['cantidad'],
                ]);
            }

            $receta->firma = FirmaReceta::firmar($receta);
            $receta->save();

            return $receta;
        });

        return response()->json([
            'folio' => $receta->folio,
            'codigo' => FirmaReceta::codigo($receta->firma),
            'estado' => $receta->estado,
            'vence_en' => $receta->vence_en,
            'paciente' => $receta->paciente->only('id', 'nombre', 'curp'),
            'medicamentos' => $this->medicamentos($receta),
        ], 201);
    }

    public function show(Request $request, $folio)
    {
        $request->validate(['codigo' => 'required']);

        $receta = Receta::where('folio', $folio)->first();
        if (!$receta || !FirmaReceta::verificar($receta, $request->codigo)) {
            return response()->json(['error' => 'Receta no encontrada'], 404);
        }

        if ($error = $this->noVigente($receta)) {
            return response()->json(['error' => $error], 409);
        }

        return [
            'folio' => $receta->folio,
            'estado' => $receta->estado,
            'paciente' => ['nombre' => $receta->paciente->nombre],
            'medicamentos' => $this->medicamentos($receta),
        ];
    }

    public function surtir(Request $request, $folio)
    {
        $key = $request->header('Idempotency-Key');
        if (!$key) {
            return response()->json(['error' => 'Falta el header Idempotency-Key'], 422);
        }

        $nodo = $request->attributes->get('nodo');

        return DB::transaction(function () use ($folio, $key, $nodo) {
            $receta = Receta::where('folio', $folio)->lockForUpdate()->first();
            if (!$receta) {
                return response()->json(['error' => 'Receta no encontrada'], 404);
            }

            // reintento con la misma llave: se regresa el mismo resultado
            $previo = Consumo::where('idempotency_key', $key)->first();
            if ($previo) {
                if ($previo->receta_id != $receta->id) {
                    return response()->json(['error' => 'Idempotency-Key repetida con otros datos'], 409);
                }
                return $this->resultadoSurtido($receta);
            }

            if ($error = $this->noVigente($receta)) {
                return response()->json(['error' => $error], 409);
            }

            $items = $receta->items()->with('medicamento')->get();
            $total = $items->sum(fn ($i) => $i->medicamento->precio * $i->cantidad);

            $paciente = Paciente::where('id', $receta->paciente_id)->lockForUpdate()->first();
            if ($paciente->cobertura < $total) {
                return response()->json(['error' => 'Cobertura insuficiente'], 422);
            }

            $paciente->cobertura -= $total;
            $paciente->save();

            $receta->estado = 'surtida';
            $receta->surtida_en = now();
            $receta->nodo_surtido_id = $nodo->id;
            $receta->save();

            foreach ($items as $i) {
                Consumo::create([
                    'receta_id' => $receta->id,
                    'medicamento_id' => $i->medicamento_id,
                    'cantidad' => $i->cantidad,
                    'nodo_id' => $nodo->id,
                    'idempotency_key' => $key,
                ]);
            }

            return $this->resultadoSurtido($receta);
        });
    }

    private function noVigente(Receta $receta)
    {
        if ($receta->estado == 'surtida') {
            return 'La receta ya fue surtida';
        }
        if ($receta->estado == 'vencida' || $receta->vence_en->isPast()) {
            if ($receta->estado != 'vencida') {
                $receta->update(['estado' => 'vencida']);
            }
            return 'La receta esta vencida';
        }
        return null;
    }

    private function medicamentos(Receta $receta)
    {
        return $receta->items()->with('medicamento')->get()->map(fn ($i) => [
            'clave' => $i->medicamento->clave,
            'nombre' => $i->medicamento->nombre,
            'cantidad' => $i->cantidad,
        ]);
    }

    private function resultadoSurtido(Receta $receta)
    {
        $receta->refresh();

        return [
            'folio' => $receta->folio,
            'estado' => $receta->estado,
            'surtida_en' => $receta->surtida_en,
            'cobertura_restante' => $receta->paciente->cobertura,
            'medicamentos' => $this->medicamentos($receta),
        ];
    }
}
