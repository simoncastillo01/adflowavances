
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            
            $table->foreignId('cliente_id')
            ->constrained('clientes')
            ->restrictOnDelete();

            $table->string('estado')->default('Planeación');
            $table->unsignedTinyInteger('progreso')->default(0);
            $table->decimal('presupuesto', 12, 2)->default(0);
            $table->decimal('gastado', 12, 2)->default(0);
            $table->date('fecha_limite')->nullable();
            $table->string('color')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
