<?php

namespace App\Http\Controllers;

use App\Models\Nacion;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;
class NacionInfoController extends Controller
{
   public function create(Request $request)  
{
    try{
        $validatedData = $request->validate([
            'nombre' => 'required|min:3|max:50',
            'descripcion' => 'required|min:10|max:255',
            'img' => 'required|min:3|max:500',
        ]);
        $personaje = Nacion::create($validatedData);
        return response()->json(['mensaje' => 'nacion creado exitosamente', 'personaje' => $personaje], 201);
    } catch(ValidationException $e){
        return response()->json([
            'error' => $e->errors(),
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
}
