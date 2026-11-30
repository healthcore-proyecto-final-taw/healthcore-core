<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medico;
use Illuminate\Http\Request;

class MedicoController extends Controller
{
    public function index()
    {
        return view('admin.medicos', ['medicos' => Medico::orderBy('nombre')->get()]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string',
            'cedula' => 'required|string|unique:medicos,cedula',
            'email' => 'required|email|unique:medicos,email',
            'password' => 'required|min:6',
        ]);

        Medico::create($datos);

        return redirect('/admin/medicos')->with('ok', 'Médico registrado');
    }

    public function cambiarEstado(Medico $medico)
    {
        $medico->update(['activo' => !$medico->activo]);

        // si se desactiva, se cierran sus sesiones en el clinico
        if (!$medico->activo) {
            $medico->tokens()->delete();
        }

        return redirect('/admin/medicos')->with('ok', 'Se actualizó a ' . $medico->nombre);
    }
}
