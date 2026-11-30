<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NodoController extends Controller
{
    public function me(Request $request)
    {
        $nodo = $request->attributes->get('nodo');

        return ['id' => $nodo->id, 'nombre' => $nodo->nombre, 'tipo' => $nodo->tipo];
    }
}
