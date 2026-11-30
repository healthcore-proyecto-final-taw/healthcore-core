<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nodo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NodoController extends Controller
{
    public function index()
    {
        return view('admin.nodos', ['nodos' => Nodo::orderBy('id')->get()]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'tipo' => 'required|in:clinico,dispensador',
        ]);

        $key = 'hc_' . Str::random(40);
        Nodo::create([
            'nombre' => $request->nombre,
            'tipo' => $request->tipo,
            'api_key_hash' => hash('sha256', $key),
        ]);

        // la clave solo se muestra esta vez, en la base queda el hash
        return redirect('/admin/nodos')->with('ok', 'Nodo creado')->with('clave', $key);
    }

    public function revocar(Nodo $nodo)
    {
        $nodo->update(['activo' => false]);

        return redirect('/admin/nodos')->with('ok', "Se revoco la API Key de {$nodo->nombre}");
    }
}
