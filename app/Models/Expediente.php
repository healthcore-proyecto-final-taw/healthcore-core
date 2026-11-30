<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expediente extends Model
{
    protected $fillable = ['paciente_id', 'medico_id', 'nodo_id', 'motivo', 'diagnostico', 'notas'];

    public function medico()
    {
        return $this->belongsTo(Medico::class);
    }
}
