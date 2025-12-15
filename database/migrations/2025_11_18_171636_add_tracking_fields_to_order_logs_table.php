<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('order_logs', function (Blueprint $table) {
            // Agregar tracking_number después de new_status
            if (!Schema::hasColumn('order_logs', 'tracking_number')) {
                $table->string('tracking_number')->nullable()->after('new_status');
            }

            // Agregar shipping_partner después de tracking_number
            if (!Schema::hasColumn('order_logs', 'shipping_partner')) {
                $table->string('shipping_partner')->nullable()->after('tracking_number');
            }
        });
    }

    public function down()
    {
        Schema::table('order_logs', function (Blueprint $table) {
            // Remover las columnas si existen
            if (Schema::hasColumn('order_logs', 'tracking_number')) {
                $table->dropColumn('tracking_number');
            }
            if (Schema::hasColumn('order_logs', 'shipping_partner')) {
                $table->dropColumn('shipping_partner');
            }
        });
    }
};
