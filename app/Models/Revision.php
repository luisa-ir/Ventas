<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Revision extends Model
{
    //
    protected $table = 'revisiones';
    protected $primaryKey = 'codigo';

    public function coche() {
        return $this->belongsTo(Coche::class, 'coche_matricula', 'matricula');
    }
}
