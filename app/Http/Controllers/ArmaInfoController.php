<?php

namespace App\Http\Controllers;

use App\Models\Arma;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class ArmaInfoController extends Controller
{
   public function create(Request $request)  // Cambiar de "datos" a "create"
{
    try{
        $validatedData = $request->validate([
            'nombre' => 'required|min:3|max:50',
            'descripcion' => 'required|min:10|max:255',
            'arma' => 'required|min:3|max:50',
            'tipo_arma' => 'required|exists:arma, id',
            'elemento' => 'required|min:3|max:50',
            'nacion' => 'required|exists:nacion,id',
            'genero' => 'required|in:masculino,femenino',
            'rareza' => 'required|integer|min:1|max:5',
            'img' => 'required|min:3|max:500',
        ]);
        $armas = Arma::create($validatedData);
        return response()->json(['mensaje' => 'arma creado exitosamente', 'arma' => $armas], 201);
    } catch(ValidationException $e){
        return response()->json([
            'error' => $e->errors(),
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
}
