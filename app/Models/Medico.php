<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Medico extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = ['nombre', 'cedula', 'email', 'password', 'activo'];

    protected $hidden = ['password'];

    protected $casts = ['password' => 'hashed', 'activo' => 'boolean'];
}
