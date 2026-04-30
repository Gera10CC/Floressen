<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $fillable = [
        'nombre',
        'slug',
        'descripcion',
        'imagen_cloudinary_url',
        'imagen_cloudinary_public_id',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->nombre);
            }
        });
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
