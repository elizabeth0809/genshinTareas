<?php

namespace App\Http\Controllers;

use App\Models\Personajes;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PersonajesController extends Controller
{
    public function infoPersonaje(int $id){
        $personaje = Personajes::find($id);
         if(!$personaje){
            return response()->json(['message' => 'Personaje no encontrado'], Response::HTTP_NOT_FOUND);
        }
        return response()->json(["nombre" => $personaje->nombre, "nacion" => $personaje->nacion]);

    }
}
