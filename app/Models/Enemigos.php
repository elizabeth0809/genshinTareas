<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enemigos extends Model
{
     protected $table = 'enemigos';
    protected $fillable = [
        'nombre',
        'descripcion',
        'grupo',
        'elemento',
        'tipo',
        'categoria',
        'ubicacion'        
    ];
    public function nacion(){
        return $this->belongsTo(Nacion::class, 'nacion');
    }
    public function elemento(){
        return $this->belongsTo(Elemento::class, 'elemento');
    }
}
