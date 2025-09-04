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
        $table->enum('genero', ['masculino', 'femenino']);
        $table->integer('rareza'); // ejemplo: 4 o 5
        $table->string('img'); // puede ser URL o path
        $table->timestamps();


        $table->unsignedBigInteger('elemento');
        $table->unsignedBigInteger('tipo');
        $table->unsignedBigInteger('tipo_arma');
        $table->unsignedBigInteger('nacion');

        // Agregar las foreign keys
            $table->foreign('elemento')->references('id')->on('elementos')->onDelete('cascade');
            $table->foreign('tipo')->references('id')->on('tipo_personaje')->onDelete('cascade');
            $table->foreign('tipo_arma')->references('id')->on('tipo_arma')->onDelete('cascade');
            $table->foreign('nacion')->references('id')->on('nacion')->onDelete('cascade');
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

