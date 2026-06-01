<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habitaciones', function (Blueprint $table) {
            $table->id();
            $table->string('num_habitacion', 10)->nullable();
            $table->unsignedBigInteger('id_categoria')->nullable();
            $table->decimal('precio', 10, 2)->nullable();
            $table->string('estado', 20)->default('disponible');
            $table->foreign('id_categoria')->references('id')->on('categorias');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habitaciones');
    }
};