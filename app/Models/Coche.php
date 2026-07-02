<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coche extends Model
{
    //
    protected $table = 'coches';
    protected $primaryKey = 'matricula';
    public $incrementing = false; // Al ser un string, desactivamos el autoincremento
    protected $keyType = 'string';

    public function cliente() {
        return $this->belongsTo(Cliente::class, 'cliente_id', 'id');
    }

    public function revisiones() {
        return $this->hasMany(Revision::class, 'coche_matricula', 'matricula');
    }

}
