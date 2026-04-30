<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'codigo_pedido',
        'fecha_pedido',
        'total',
        'metodo_pago',
        'metodo_envio',
        'estado',
        'comprobante_pago_cloudinary_id',
        'comprobante_pago_cloudinary_url',
        'observaciones',
        'numero_sucursal',
        'instrucciones_envio',
    ];

    protected $casts = [
        'fecha_pedido' => 'datetime',
        'total' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->codigo_pedido)) {
                // Generar código único en formato GA-YYYYMMDD-XXXX
                $date = now()->format('Ymd');
                $lastOrder = static::whereDate('created_at', today())->latest('id')->first();
                $sequential = $lastOrder ? (int) substr($lastOrder->codigo_pedido, -4) + 1 : 1;
                $order->codigo_pedido = 'GA-' . $date . '-' . str_pad($sequential, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopePendiente($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopePagado($query)
    {
        return $query->where('estado', 'pagado');
    }
}
