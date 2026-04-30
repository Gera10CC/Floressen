<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->timestamp('fecha_pedido')->useCurrent();
            $table->decimal('total', 10, 2);
            $table->enum('metodo_pago', ['simpe_movil', 'efectivo_contra_entrega']);
            $table->enum('metodo_envio', ['uber_flash', 'correos', 'retiro_tienda']);
            $table->enum('estado', ['pendiente', 'pagado', 'enviado', 'entregado', 'cancelado'])->default('pendiente');
            $table->string('comprobante_pago_cloudinary_id')->nullable();
            $table->string('comprobante_pago_cloudinary_url')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
