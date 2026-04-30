<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'nombre',
        'slug',
        'descripcion',
        'precio_venta',
        'precio_encargo',
        'precio_oferta',
        'stock',
        'category_id',
        'imagen_principal_cloudinary_id',
        'imagen_principal_cloudinary_url',
        'en_oferta',
        'destacado',
    ];

    protected $casts = [
        'precio_venta' => 'decimal:2',
        'precio_encargo' => 'decimal:2',
        'precio_oferta' => 'decimal:2',
        'en_oferta' => 'boolean',
        'destacado' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->nombre);
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('orden');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isAvailable()
    {
        return $this->stock > 0;
    }

    public function getEstadoStockAttribute()
    {
        return $this->stock > 0 ? 'Disponible' : 'Agotado';
    }
}
