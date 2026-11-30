<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    protected $fillable = [
        'folio', 'paciente_id', 'medico_id', 'expediente_id', 'estado',
        'firma', 'vence_en', 'surtida_en', 'nodo_surtido_id',
    ];

    protected $hidden = ['firma'];

    protected $casts = ['vence_en' => 'datetime', 'surtida_en' => 'datetime'];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function medico()
    {
        return $this->belongsTo(Medico::class);
    }

    public function items()
    {
        return $this->hasMany(RecetaItem::class);
    }
}
