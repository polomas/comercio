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
        // Agrega el índice compuesto que optimiza la búsqueda de stock:
        // where('product_id', X)->where('size', Y)->where('status', 1)
        Schema::table('products_attributes', function (Blueprint $table) {
            $table->index(['product_id', 'size', 'status'], 'product_stock_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products_attributes', function (Blueprint $table) {
            // Eliminar el índice si se revierte la migración
            $table->dropIndex('product_stock_idx');
        });
    }
};
