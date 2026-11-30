<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicamento extends Model
{
    protected $fillable = ['clave', 'nombre', 'controlado', 'precio'];

    protected $casts = ['controlado' => 'boolean', 'precio' => 'float'];
}
