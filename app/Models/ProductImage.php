<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'cloudinary_public_id',
        'cloudinary_url',
        'orden',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
