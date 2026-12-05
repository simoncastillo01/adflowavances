<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'nombre',
        'industria',
        'contacto',
        'cargo',
        'email',
        'telefono',
        'ciudad',
        'color',
        'estado',
        'notas',
    ];

    public function proyectos(): HasMany
    {
        return $this->hasMany(Proyecto::class, 'cliente_id');
    }
}
