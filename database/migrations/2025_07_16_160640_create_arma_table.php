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
        Schema::create('arma', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion');
            $table->text('pasiva');
            $table->integer('rareza');
            $table->string('img');
            $table->timestamps();

            $table->unsignedBigInteger('tipo_arma');
            //foreng keys
            $table->foreign('tipo_arma')->references('id')->on('tipo_arma')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arma');
    }
};
