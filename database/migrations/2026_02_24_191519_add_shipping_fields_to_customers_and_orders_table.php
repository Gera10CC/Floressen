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
        // Agregar campos de ubicación a customers
        Schema::table('customers', function (Blueprint $table) {
            $table->string('provincia')->nullable()->after('direccion');
            $table->string('canton')->nullable()->after('provincia');
            $table->string('distrito')->nullable()->after('canton');
            $table->text('referencia')->nullable()->after('distrito');
        });

        // Agregar campos específicos de envío a orders
        Schema::table('orders', function (Blueprint $table) {
            $table->string('numero_sucursal')->nullable()->after('metodo_envio');
            $table->text('instrucciones_envio')->nullable()->after('numero_sucursal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['provincia', 'canton', 'distrito', 'referencia']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['numero_sucursal', 'instrucciones_envio']);
        });
    }
};
