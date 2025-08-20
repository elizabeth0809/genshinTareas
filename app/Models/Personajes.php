<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Personajes extends Model
{
    protected $table = 'personajes';

    protected $fillable = [
        'nombre',
        'descripcion',
        'tipo_arma',
        'tipo',
        'elemento',
        'nacion',
        'genero',
        'rareza',
        'img'
    ];

    public function nacion(){
        return $this->belongsTo(Nacion::class, 'nacion');
    }
    public function tipoArma(){
        return $this->belongsTo(Arma::class, 'tipo_arma');
    }
    public function tipoPersonaje(){
        return $this->belongsTo(TipoPersonaje::class, 'tipo_personaje');
    }
    public function elemento(){
        return $this->belongsTo(Elemento::class, 'elemento');
    }
}
