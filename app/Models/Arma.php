<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arma extends Model
{
   protected $table = 'arma';

    protected $fillable = [
        'nombre',
        'descripcion',
        'arma',
        'tipo',
        'rareza',
        'img'
    ];

}
