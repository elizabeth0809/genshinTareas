<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enemigos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion');
            $table->string('grupo');

            // ✅ DEJAR SOLO ESTAS:
            $table->unsignedBigInteger('elemento');
            $table->unsignedBigInteger('tipo');
            $table->unsignedBigInteger('categoria');
            $table->unsignedBigInteger('ubicacion');
            
            $table->timestamps();

            // Agregar las foreign keys
            $table->foreign('elemento')->references('id')->on('elementos')->onDelete('cascade');
            $table->foreign('tipo')->references('id')->on('tipo_enemigo')->onDelete('cascade');
            $table->foreign('categoria')->references('id')->on('categoria_enemigo')->onDelete('cascade');
            $table->foreign('ubicacion')->references('id')->on('nacion')->onDelete('cascade');
        });
    }
   
    public function down(): void
    {
        Schema::dropIfExists('enemigos');
    }
};