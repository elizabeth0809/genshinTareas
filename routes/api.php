<?php

use App\Http\Controllers\ArmaInfoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaEnemigoController;
use App\Http\Controllers\ElementoController;
use App\Http\Controllers\EnemigosInfoController;
use App\Http\Controllers\NacionInfoController;
use App\Http\Controllers\PersonajeInfoController;
use App\Http\Controllers\TipoArmaController;
use App\Http\Controllers\TipoEnemigoController;
use App\Http\Controllers\TipoPersonajeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
// Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
});
//personaje
Route::post("/personaje", [PersonajeInfoController::class, "create"]);
Route::put("/personaje/{id}", [PersonajeInfoController::class, "update"]);
Route::delete("/personaje/{id}", [PersonajeInfoController::class, "delete"]);
Route::post("/tipoPersonaje", [TipoPersonajeController::class, "create"]);
//enemigo
Route::post("/enemigo", [EnemigosInfoController::class, "create"]);
Route::put("/enemigo/{id}", [EnemigosInfoController::class, "update"]);
Route::delete("/enemigo/{id}", [EnemigosInfoController::class, "delete"]);

Route::post("/tipoenemigo", [TipoEnemigoController::class, "create"]);
Route::post("/categoriaenemigo", [CategoriaEnemigoController::class, "create"]);


//nacion
Route::post("/nacion", [NacionInfoController::class, "create"]);
//arma
Route::post("/arma", [ArmaInfoController::class, "create"]);
Route::put("/arma/{id}", [ArmaInfoController::class, "update"]);
Route::delete("/arma/{id}", [ArmaInfoController::class, "delete"]);
Route::post("/tipoArma", [TipoArmaController::class, "create"]);
//elemento
Route::post("/elemento", [ElementoController::class, "create"]);

