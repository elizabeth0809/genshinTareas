<?php

namespace App\Http\Controllers;

use App\Models\Elemento;
use Illuminate\Http\Request;

use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;
class ElementoController extends Controller
{
    public function create(Request $request)  
{
    try{
        $validatedData = $request->validate([
            'nombre' => 'required|min:3|max:50',
        ]);
        $elemento = Elemento::create($validatedData);
        return response()->json(['mensaje' => 'elemento creado exitosamente', 'elemento' => $elemento], 201);
    } catch(ValidationException $e){
        return response()->json([
            'error' => $e->errors(),
        ], Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
}
