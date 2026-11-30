<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nodo extends Model
{
    protected $fillable = ['nombre', 'tipo', 'api_key_hash', 'activo'];

    protected $hidden = ['api_key_hash'];

    protected $casts = ['activo' => 'boolean'];
}
