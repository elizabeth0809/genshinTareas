<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EnemigosController extends Controller
{
    public function create(Request $request)  // Cambiar de "datos" a "create"
{
    try{
        $validatedData = $request->validate([
            'nombre' => 'required|min:3|max:50',
            'descripcion' => 'required|min:10|max:255',
            'tipo_arma' => 'required|exists:tipo_arma,id',
            'tipo' => 'required|exists:tipo_personaje,id',
            'elemento' => 'required|exists:elementos,id',
            'nacion' => 'required|exists:nacion,id',
            'genero' => 'required|in:masculino,femenino',
            'rareza' => 'required|integer|min:1|max:5',
            'img' => 'required|min:3|max:500',
        ]);
        $personaje = Personajes::create($validatedData);
        return response()->json(['mensaje' => 'Personaje creado exitosamente', 'personaje' => $personaje], 201);
    } catch(ValidationException $e){
        return response()->json([
            'error' => $e->errors(),
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
}
