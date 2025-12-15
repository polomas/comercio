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
        Schema::table('products', function (Blueprint $table) {
            $table->integer('stock_alert')->default(5)->after('stock'); // Umbral para alerta de bajo stock
            $table->enum('stock_status', ['in_stock', 'out_of_stock', 'low_stock'])->default('in_stock')->after('stock_alert');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['stock_alert', 'stock_status']);
        });
    }
};
