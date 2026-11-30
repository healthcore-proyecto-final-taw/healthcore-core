<?php

namespace App\Http\Middleware;

use App\Models\Nodo;
use Closure;
use Illuminate\Http\Request;

class NodoApiKey
{
    public function handle(Request $request, Closure $next)
    {
        $key = $request->header('X-API-KEY');
        if (!$key) {
            return response()->json(['error' => 'Falta la API Key'], 401);
        }

        $nodo = Nodo::where('api_key_hash', hash('sha256', $key))->first();
        if (!$nodo || !$nodo->activo) {
            return response()->json(['error' => 'API Key invalida o revocada'], 401);
        }

        $request->attributes->set('nodo', $nodo);

        return $next($request);
    }
}
