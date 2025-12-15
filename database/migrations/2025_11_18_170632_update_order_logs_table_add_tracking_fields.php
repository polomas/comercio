<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('order_logs', function (Blueprint $table) {
            // Agregar nuevas columnas
            $table->string('tracking_number')->nullable()->after('new_status');
            $table->string('shipping_partner')->nullable()->after('tracking_number');

            // Renombrar la columna 'notes' si existe, o crearla
            if (!Schema::hasColumn('order_logs', 'notes')) {
                $table->text('notes')->nullable()->after('shipping_partner');
            }

            // Agregar índices para mejor performance
            $table->index('order_id');
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::table('order_logs', function (Blueprint $table) {
            // Remover las columnas agregadas
            $table->dropColumn(['tracking_number', 'shipping_partner']);
            $table->dropIndex(['order_id']);
            $table->dropIndex(['created_at']);
        });
    }
};
