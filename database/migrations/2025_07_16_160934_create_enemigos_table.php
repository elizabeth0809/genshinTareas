<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
       public function up(): void
    {
        Schema::create('enemigos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion');
            $table->string('grupo');
            $table->integer('elemento');
            $table->integer('tipo');
            $table->string('categoria');
            $table->integer('ubicacion');
            $table->timestamps();
        });
    }
   
    public function down(): void
    {
        Schema::dropIfExists('enemigos');
    }
};
