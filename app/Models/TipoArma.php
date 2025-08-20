<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoArma extends Model
{
    protected $table = 'tipo_arma';

    protected $fillable = [
        'nombre_tipo',
    ];
    public function personaje(){
        return $this->hasMany(Personajes::class);
    }
}
