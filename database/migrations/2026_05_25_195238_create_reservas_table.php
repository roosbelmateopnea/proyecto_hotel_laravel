<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_usuario')->nullable();
            $table->unsignedBigInteger('id_habitacion')->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_final')->nullable();
            $table->integer('num_personas')->nullable();
            $table->decimal('precio', 10, 2)->nullable();
            $table->string('estado', 20)->default('activa');
            $table->unsignedBigInteger('id_metodo_pago')->nullable();
            $table->timestamps();
            $table->foreign('id_usuario')->references('id')->on('users');
            $table->foreign('id_habitacion')->references('id')->on('habitaciones');
            $table->foreign('id_metodo_pago')->references('id')->on('metodos_pago');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};