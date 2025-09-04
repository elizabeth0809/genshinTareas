<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoriaEnemigo extends Model
{
    protected $table = 'categoria_enemigo';

    protected $fillable = [
        'nombre_categoria_enemigo',
    ];
    public function enemigos(){
        return $this->hasMany(Enemigos::class);
    }
}
