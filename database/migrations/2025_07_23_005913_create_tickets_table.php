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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('cedula');
            $table->string('departamento');
            $table->string('contacto');
            $table->string('correo');
            $table->enum('tipo', ['Redes', 'Software', 'Hardware']);
            $table->text('descripcion');
            $table->string('evidencia')->nullable();
            $table->unsignedBigInteger('usuario_id');
            $table->unsignedBigInteger('soportista_id')->nullable();
$table->enum('estado', ['Abierto', 'En Revisión', 'En Proceso', 'Finalizado'])->default('Abierto');

            $table->timestamps();
        
            $table->foreign('usuario_id')->references('id')->on('users');
            $table->foreign('soportista_id')->references('id')->on('users');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
