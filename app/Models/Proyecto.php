<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Proyecto extends Model
{
    use HasFactory;

    protected $table = 'proyectos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'cliente_id',
        'estado',
        'progreso',
        'presupuesto',
        'gastado',
        'fecha_limite',
        'color',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function tareas(): HasMany
    {
        return $this->hasMany(Tarea::class, 'proyecto_id');
    }

    public function miembros(): BelongsToMany
{
    return $this->belongsToMany(
        Usuario::class,
        'proyecto_miembros',
        'proyecto_id',
        'usuario_id'
    );
}
}
