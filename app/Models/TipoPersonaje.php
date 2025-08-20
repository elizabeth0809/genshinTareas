<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoPersonaje extends Model
{
    protected $table = 'tipo_personaje';

    protected $fillable = [
        'nombre_tipo_personaje',
    ];
    public function personaje(){
        return $this->hasMany(Personajes::class);
    }
}
