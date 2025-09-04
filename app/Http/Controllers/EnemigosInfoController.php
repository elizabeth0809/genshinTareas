<?php

namespace App\Http\Controllers;

use App\Models\Enemigos;
use Illuminate\Http\Request;

use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;
class EnemigosInfoController extends Controller
{
    public function create(Request $request)  // Cambiar de "datos" a "create"
{
    try{
        $validatedData = $request->validate([
            'nombre' => 'required|min:3|max:50',
            'descripcion' => 'required|min:10|max:255',
            'grupo' => 'required|min:3|max:50',
            'elemento' => 'required|exists:elementos,id',
            'tipo' => 'required|exists:tipo_enemigo,id',
            'categoria' => 'required|exists:categoria_enemigo,id',
            'ubicacion' => 'required|exists:nacion,id',
        
        ]);
        $enemigo = Enemigos::create($validatedData);
        return response()->json(['mensaje' => 'Personaje enemigo exitosamente', 'enemigo' => $enemigo], 201);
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
        $enemigos = Enemigos::findOrFail($id);
        
        $validatedData = $request->validate([
            'nombre' => 'sometimes|required|min:3|max:50',
            'descripcion' => 'sometimes|required|min:10|max:255',
            'grupo' => 'sometimes|required|min:3|max:50',
            'elemento' => 'sometimes|required|exists:elementos,id',
            'tipo' => 'sometimes|required|exists:tipo_enemigo,id',
            'categoria' => 'sometimes|required|exists:categoria_enemigo,id',
            'ubicacion' => 'sometimes|required|exists:nacion,id',
        ]);
        
        $enemigos->update($validatedData);
        
        return response()->json([
            'mensaje' => 'enemigo actualizado exitosamente', 
            'personaje' => $enemigos->fresh()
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
        $enemigos = Enemigos::findOrFail($id);

        // Eliminar el personaje
        $enemigos->delete();
        
        return response()->json([
            'mensaje' => 'enemigo eliminado exitosamente',
          
        ], 200);
        
    } catch(ValidationException $e) {
        return response()->json([
            'error' => 'enemigo no encontrado'
        ], Response::HTTP_NOT_FOUND);
        
    } catch(ValidationException $e) {
        return response()->json([
            'error' => 'Error al eliminar el personaje'
        ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}
}
