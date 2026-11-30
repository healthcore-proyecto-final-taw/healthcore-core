<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recarga extends Model
{
    const UPDATED_AT = null;

    protected $fillable = ['paciente_id', 'monto', 'nodo_id', 'idempotency_key'];

    protected $casts = ['monto' => 'float'];
}
