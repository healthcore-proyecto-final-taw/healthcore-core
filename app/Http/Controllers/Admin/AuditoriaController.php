<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Consumo;
use App\Models\Nodo;
use Illuminate\Http\Request;

class AuditoriaController extends Controller
{
    public function index(Request $request)
    {
        $consulta = Consumo::with(['receta:id,folio', 'medicamento', 'nodo:id,nombre']);

        if ($request->boolean('controlados')) {
            $consulta->whereHas('medicamento', fn ($q) => $q->where('controlado', true));
        }
        if ($request->filled('nodo')) {
            $consulta->where('nodo_id', $request->nodo);
        }

        $consumos = $consulta->orderByDesc('created_at')->limit(200)->get();

        // total de piezas por medicamento de lo que se esta mostrando
        $totales = $consumos->groupBy('medicamento_id')->map(fn ($c) => [
            'medicamento' => $c->first()->medicamento,
            'piezas' => $c->sum('cantidad'),
        ])->sortByDesc('piezas');

        return view('admin.auditoria', [
            'consumos' => $consumos,
            'totales' => $totales,
            'nodos' => Nodo::where('tipo', 'dispensador')->orderBy('nombre')->get(),
        ]);
    }
}
