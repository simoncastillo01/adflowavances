<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tarea extends Model
{
    use HasFactory;

    protected $table = 'tareas';

    protected $fillable = [
        'titulo',
        'descripcion',
        'proyecto_id',
        'asignado_id',
        'prioridad',
        'estado',
        'progreso',
        'fecha_limite',
    ];

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class, 'proyecto_id');
    }

    public function asignado(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'asignado_id');
    }

    public function archivos(): HasMany
    {
        return $this->hasMany(Archivo::class, 'tarea_id');
    }
    
    public function etiquetas(): HasMany
{
    return $this->hasMany(TareaTag::class, 'tarea_id');
}
    
}
