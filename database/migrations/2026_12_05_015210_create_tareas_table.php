
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tareas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion')->nullable();

            $table->foreignId('proyecto_id')
                ->constrained('proyectos')
                ->cascadeOnDelete();

            $table->foreignId('asignado_id')
                ->nullable()
                ->constrained('usuarios')
                ->nullOnDelete();

            $table->string('prioridad')->default('Media');
            $table->string('estado')->default('Pendiente');
            $table->unsignedTinyInteger('progreso')->default(0);
            $table->date('fecha_limite')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tareas');
    }
};
