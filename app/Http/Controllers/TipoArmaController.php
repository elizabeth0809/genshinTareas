<?php

namespace App\Http\Controllers;

use App\Models\TipoArma as ModelsTipoArma;
use Illuminate\Http\Request;

use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;
class TipoArmaController extends Controller
{
   public function create(Request $request)  
{
    try{
        $validatedData = $request->validate([
            'nombre_tipo' => 'required|min:3|max:50',
        ]);
        $tipo_arma = ModelsTipoArma::create($validatedData);
        return response()->json(['mensaje' => 'tipo de arma creado exitosamente', 'tipo_arma' => $tipo_arma], 201);
    } catch(ValidationException $e){
        return response()->json([
            'error' => $e->errors(),
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
}
