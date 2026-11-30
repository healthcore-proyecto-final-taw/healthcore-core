<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TipoNodo
{
    public function handle(Request $request, Closure $next, string $tipo)
    {
        if ($request->attributes->get('nodo')->tipo != $tipo) {
            return response()->json(['error' => 'Este nodo no tiene permiso'], 403);
        }

        return $next($request);
    }
}
