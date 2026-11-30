<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consumo extends Model
{
    const UPDATED_AT = null;

    protected $fillable = ['receta_id', 'medicamento_id', 'cantidad', 'nodo_id', 'idempotency_key'];

    public function receta()
    {
        return $this->belongsTo(Receta::class);
    }

    public function medicamento()
    {
        return $this->belongsTo(Medicamento::class);
    }

    public function nodo()
    {
        return $this->belongsTo(Nodo::class);
    }
}
