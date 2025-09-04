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
            'pasiva' => 'required|min:10|max:255',
            'tipo_arma' => 'required|exists:tipo_arma,id',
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

public function update(Request $request, $id)
{
    try {
        // Verificar que el personaje existe
        $armas = Arma::findOrFail($id);
        
        $validatedData = $request->validate([
            'nombre' => 'sometimes|required|min:3|max:50',
            'descripcion' => 'sometimes|required|min:10|max:255',
            'grupo' => 'sometimes|required|min:3|max:50',
            'elemento' => 'sometimes|required|exists:elementos,id',
            'tipo' => 'sometimes|required|exists:tipo_enemigo,id',
            'categoria' => 'sometimes|required|exists:categoria_enemigo,id',
            'ubicacion' => 'sometimes|required|exists:nacion,id',
        ]);
        
        $armas->update($validatedData);
        
        return response()->json([
            'mensaje' => 'arma actualizado exitosamente', 
            'personaje' => $armas->fresh()
        ], 200);
        
    } catch(ValidationException $e) {
        return response()->json([
            'error' => $e->errors(),
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
        
    }
}
public function delete($id)
{
    try {
        // Buscar el personaje por ID
        $armas = Arma::findOrFail($id);

        // Eliminar el personaje
        $armas->delete();
        
        return response()->json([
            'mensaje' => 'arma eliminado exitosamente',
          
        ], 200);
        
    } catch(ValidationException $e) {
        return response()->json([
            'error' => 'arma no encontrado'
        ], Response::HTTP_NOT_FOUND);
        
    } catch(ValidationException $e) {
        return response()->json([
            'error' => 'Error al eliminar el personaje'
        ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}
}
