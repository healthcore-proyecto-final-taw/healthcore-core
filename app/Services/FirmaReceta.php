<?php

namespace App\Services;

use App\Models\Receta;

class FirmaReceta
{
    public static function firmar(Receta $receta): string
    {
        $items = $receta->items()->with('medicamento')->get()
            ->map(fn ($i) => $i->medicamento->clave . ':' . $i->cantidad)
            ->sort()->implode(',');

        $datos = implode('|', [
            $receta->folio,
            $receta->paciente_id,
            $receta->medico_id,
            $receta->vence_en->format('Y-m-d H:i:s'),
            $items,
        ]);

        return hash_hmac('sha256', $datos, config('services.firma.secret'));
    }

    // el codigo que se le da al paciente son los primeros 6 caracteres de la firma
    public static function codigo(string $firma): string
    {
        return strtoupper(substr($firma, 0, 6));
    }

    public static function verificar(Receta $receta, string $codigo): bool
    {
        $firma = self::firmar($receta);

        return hash_equals($receta->firma, $firma) && hash_equals(self::codigo($firma), strtoupper($codigo));
    }
}
