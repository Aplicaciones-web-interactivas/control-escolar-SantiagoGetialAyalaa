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
        Schema::create('tareas', function (Blueprint $table) {

            $table->id();

            // 🔥 DATOS DE LA TAREA
            $table->string('titulo');
            $table->text('descripcion')->nullable();

            // 🔥 RELACIÓN CON GRUPO
            $table->foreignId('grupo_id')
                  ->constrained('grupos')
                  ->onDelete('cascade');

            // 🔥 MAESTRO QUE CREA LA TAREA
            $table->foreignId('usuario_id')
                  ->constrained('usuarios')
                  ->onDelete('cascade');

            // 🔥 FECHA LÍMITE
            $table->date('fecha_entrega');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tareas');
    }
};