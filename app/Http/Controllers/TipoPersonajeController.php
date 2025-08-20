<?php

namespace App\Http\Controllers;

use App\Models\TipoPersonaje;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;
class TipoPersonajeController extends Controller
{
  public function create(Request $request)  
{
    try{
        $validatedData = $request->validate([
            'nombre_tipo_personaje' => 'required|min:3|max:50',
        ]);
        $tipo_personaje = TipoPersonaje::create($validatedData);
        return response()->json(['mensaje' => 'tipo de personaje creado exitosamente', 'tipo_arma' => $tipo_personaje], 201);
    } catch(ValidationException $e){
        return response()->json([
            'error' => $e->errors(),
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
}
