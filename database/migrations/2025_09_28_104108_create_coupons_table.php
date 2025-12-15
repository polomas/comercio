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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('coupon_option')->nullable();
            $table->string('coupon_code');
            $table->text('categories')->nullable();
            $table->text('brands')->nullable();
            $table->text('users')->nullable();
            $table->string('coupon_type')->nullable();
            $table->string('amount_type')->nullable();
            $table->decimal('amount', 10, 2)->default(0);
            $table->integer('min_qty')->nullable();
            $table->integer('max_qty')->nullable();
            $table->decimal('min_cart_value', 10, 2)->nullable();
            $table->decimal('max_cart_value', 10, 2)->nullable();
            $table->integer('total_usage_limit')->default(0);
            $table->integer('usage_limit_per_user')->default(0);
            $table->decimal('max_discount', 10, 2)->nullable();
            $table->date('expiry_date')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->tinyInteger('visible')->default(0);
            $table->integer('used_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
