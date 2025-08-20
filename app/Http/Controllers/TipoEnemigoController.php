<?php

namespace App\Http\Controllers;

use App\Models\TipoEnemigo;
use Illuminate\Http\Request;

use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;
class TipoEnemigoController extends Controller
{
     public function create(Request $request)  
{
    try{
        $validatedData = $request->validate([
            'nombre_tipo_enemigo' => 'required|min:3|max:50',
        ]);
        $tipo_enemigo = TipoEnemigo::create($validatedData);
        return response()->json(['mensaje' => 'tipo de enemigo creado exitosamente', 'tipo_arma' => $tipo_enemigo], 201);
    } catch(ValidationException $e){
        return response()->json([
            'error' => $e->errors(),
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
}
