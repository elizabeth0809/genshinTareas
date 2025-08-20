<?php

use App\Http\Controllers\ElementoController;
use App\Http\Controllers\NacionInfoController;
use App\Http\Controllers\PersonajeInfoController;
use App\Http\Controllers\TipoArmaController;
use App\Http\Controllers\TipoEnemigoController;
use App\Http\Controllers\TipoPersonajeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
//personaje
Route::post("/personaje", [PersonajeInfoController::class, "create"]);
Route::put("/personaje/{id}", [PersonajeInfoController::class, "update"]);
Route::delete("/personaje/{id}", [PersonajeInfoController::class, "delete"]);
Route::post("/tipoPersonaje", [TipoPersonajeController::class, "create"]);
//enemigo
Route::post("/tipoenemigo", [TipoEnemigoController::class, "create"]);

//nacion
Route::post("/nacion", [NacionInfoController::class, "create"]);
//arma
Route::post("/tipoArma", [TipoArmaController::class, "create"]);
//elemento
Route::post("/elemento", [ElementoController::class, "create"]);

