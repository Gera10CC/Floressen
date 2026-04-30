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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('codigo_pedido', 20)->nullable()->unique()->after('id');
        });
        
        // Generar códigos para pedidos existentes
        $orders = \App\Models\Order::all();
        foreach ($orders as $order) {
            $order->codigo_pedido = 'GA-' . date('Y') . '-' . str_pad($order->id, 4, '0', STR_PAD_LEFT);
            $order->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('codigo_pedido');
        });
    }
};
