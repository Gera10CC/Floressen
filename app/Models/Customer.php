<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'direccion',
        'provincia',
        'canton',
        'distrito',
        'referencia',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
