<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MiniSlider extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'subtitulo',
        'enlace',
        'cloudinary_url',
        'cloudinary_public_id',
        'orden',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'orden' => 'integer',
    ];

    /**
     * Scope para obtener solo sliders activos
     */
    public function scopeActivo($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Scope para obtener sliders ordenados
     */
    public function scopeOrdenados($query)
    {
        return $query->orderBy('orden', 'asc')->orderBy('created_at', 'desc');
    }
}
