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
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'tracking_link')) {
                    $table->string('tracking_link', 1000)->nullable()->after('tracking_number');
                }
            });
        }

        if (Schema::hasTable('order_logs')) {
            Schema::table('order_logs', function (Blueprint $table) {
                if (!Schema::hasColumn('order_logs', 'tracking_link')) {
                    $table->string('tracking_link', 1000)->nullable()->after('tracking_number');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'tracking_link')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('tracking_link');
            });
        }

        if (Schema::hasTable('order_logs') && Schema::hasColumn('order_logs', 'tracking_link')) {
            Schema::table('order_logs', function (Blueprint $table) {
                $table->dropColumn('tracking_link');
            });
        }
    }
};
