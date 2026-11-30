<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecetaItem extends Model
{
    public $timestamps = false;

    protected $fillable = ['receta_id', 'medicamento_id', 'cantidad'];

    public function medicamento()
    {
        return $this->belongsTo(Medicamento::class);
    }
}
