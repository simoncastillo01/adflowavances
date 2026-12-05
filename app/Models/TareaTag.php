<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TareaTag extends Model
{
    use HasFactory;

    protected $table = 'tarea_tags';

    public $timestamps = false;

    protected $fillable = [
        'tarea_id',
        'tag',
    ];

    public function tarea(): BelongsTo
    {
        return $this->belongsTo(Tarea::class, 'tarea_id');
    }
}