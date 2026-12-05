<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarea_tags', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tarea_id')
                  ->constrained('tareas')
                  ->cascadeOnDelete();

            $table->string('tag');

            $table->unique(['tarea_id', 'tag']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarea_tags');
    }
};