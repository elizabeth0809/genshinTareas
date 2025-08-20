<?php

namespace App\Http\Controllers;
use App\Models\Personajes;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;
class PersonajeInfoController extends Controller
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
public function update(Request $request, $id)
{
    try {
        // Verificar que el personaje existe
        $personaje = Personajes::findOrFail($id);
        
        $validatedData = $request->validate([
            'nombre' => 'sometimes|required|min:3|max:50',
            'descripcion' => 'sometimes|required|min:10|max:255',
            'tipo_arma' => 'sometimes|required|exists:tipo_arma,id',
            'tipo' => 'sometimes|required|exists:tipo_personaje,id',
            'elemento' => 'sometimes|required|exists:elementos,id',
            'nacion' => 'sometimes|required|exists:nacion,id',
            'genero' => 'sometimes|required|in:masculino,femenino',
            'rareza' => 'sometimes|required|integer|min:1|max:5',
            'img' => 'sometimes|required|min:3|max:500',
        ]);
        
        $personaje->update($validatedData);
        
        return response()->json([
            'mensaje' => 'Personaje actualizado exitosamente', 
            'personaje' => $personaje->fresh()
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
        $personaje = Personajes::findOrFail($id);

        // Eliminar el personaje
        $personaje->delete();
        
        return response()->json([
            'mensaje' => 'Personaje eliminado exitosamente',
          
        ], 200);
        
    } catch(ValidationException $e) {
        return response()->json([
            'error' => 'Personaje no encontrado'
        ], Response::HTTP_NOT_FOUND);
        
    } catch(ValidationException $e) {
        return response()->json([
            'error' => 'Error al eliminar el personaje'
        ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}

}
