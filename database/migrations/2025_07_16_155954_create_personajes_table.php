<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up()
{
    Schema::create('personajes', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->text('descripcion');
        $table->integer('tipo_arma');
        $table->integer('tipo');
        $table->integer('elemento');
        $table->integer('nacion');
        $table->enum('genero', ['masculino', 'femenino']);
       $table->integer('rareza'); // ejemplo: 4 o 5
        $table->string('img'); // puede ser URL o path
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personajes');
    }
};

