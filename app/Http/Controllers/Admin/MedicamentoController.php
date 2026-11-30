<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicamento;
use Illuminate\Http\Request;

class MedicamentoController extends Controller
{
    public function index()
    {
        return view('admin.medicamentos', ['medicamentos' => Medicamento::orderBy('clave')->get()]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'clave' => 'required|string|unique:medicamentos,clave',
            'nombre' => 'required|string',
            'precio' => 'required|numeric|min:0',
        ]);
        $datos['clave'] = strtoupper($datos['clave']);
        $datos['controlado'] = $request->boolean('controlado');

        Medicamento::create($datos);

        return redirect('/admin/medicamentos')->with('ok', 'Medicamento agregado');
    }

    public function update(Request $request, Medicamento $medicamento)
    {
        $datos = $request->validate(['precio' => 'required|numeric|min:0']);
        $datos['controlado'] = $request->boolean('controlado');

        $medicamento->update($datos);

        return redirect('/admin/medicamentos')->with('ok', "Se actualizó {$medicamento->clave}");
    }
}
