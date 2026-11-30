<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $fillable = ['nombre', 'curp', 'fecha_nacimiento', 'cobertura'];

    protected $casts = ['fecha_nacimiento' => 'date:Y-m-d', 'cobertura' => 'float'];

    public function expedientes()
    {
        return $this->hasMany(Expediente::class);
    }
}
