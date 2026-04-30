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
        Schema::table('categories', function (Blueprint $table) {
            $table->string('imagen_cloudinary_url')->nullable()->after('descripcion');
            $table->string('imagen_cloudinary_public_id')->nullable()->after('imagen_cloudinary_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['imagen_cloudinary_url', 'imagen_cloudinary_public_id']);
        });
    }
};
