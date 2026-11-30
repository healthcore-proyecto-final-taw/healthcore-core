<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $medico = Medico::where('email', $request->email)->first();
        if (!$medico || !$medico->activo || !Hash::check($request->password, $medico->password)) {
            return response()->json(['error' => 'Correo o contraseña incorrectos'], 401);
        }

        $token = $medico->createToken('clinico')->plainTextToken;

        return [
            'token' => $token,
            'medico' => $medico->only('id', 'nombre', 'cedula', 'email'),
        ];
    }
}
