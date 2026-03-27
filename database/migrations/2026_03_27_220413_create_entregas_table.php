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
        Schema::create('entregas', function (Blueprint $table) {

            $table->id();

            // 🔥 RELACIÓN CON TAREA
            $table->foreignId('tarea_id')
                  ->constrained('tareas')
                  ->onDelete('cascade');

            // 🔥 ALUMNO QUE ENTREGA
            $table->foreignId('usuario_id')
                  ->constrained('usuarios')
                  ->onDelete('cascade');

            // 🔥 ARCHIVO PDF
            $table->string('archivo');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entregas');
    }
};