<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoEnemigo extends Model
{
    protected $table = 'tipo_enemigo';

    protected $fillable = [
        'nombre_tipo_enemigo',
    ];
    public function enemigos(){
        return $this->hasMany(Enemigos::class);
    }
}
