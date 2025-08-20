<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nacion extends Model
{
    protected $table = 'nacion';
    protected $fillable = [
        'nombre',
        'descripcion',
        'img'
    ];
    public function personaje(){
        return $this->hasMany(Personajes::class);
    }
}
