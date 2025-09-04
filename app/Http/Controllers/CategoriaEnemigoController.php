<?php

namespace App\Http\Controllers;

use App\Models\CategoriaEnemigo;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;
class CategoriaEnemigoController extends Controller
{
    public function create(Request $request)  
{
    try{
        $validatedData = $request->validate([
            'nombre_categoria_enemigo' => 'required|min:3|max:50',
        ]);
        $categoria_enemigo = CategoriaEnemigo::create($validatedData);
        return response()->json(['mensaje' => 'categoria de enemigo creado exitosamente', 'categoria_enemigo' => $categoria_enemigo], 201);
    } catch(ValidationException $e){
        return response()->json([
            'error' => $e->errors(),
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
}
