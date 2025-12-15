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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->integer('category_id');
            $table->integer('brand_id')->nullable();
            $table->integer('admin_id');
            $table->string('admin_role');

            $table->string('product_name');
            $table->string('product_url')->nullable()->unique();
            $table->string('product_code');
            $table->string('product_color');
            $table->string('family_color');
            $table->string('group_code')->nullable();
            $table->float('product_price');
            $table->float('product_discount');
            $table->float('product_discount_amount');

            $table->string('discount_aplied_on');
            $table->float('product_gst')->default(0);
            $table->float('final_price');
            $table->string('main_image')->nullable();

            $table->float('product_weight')->default(0);
            $table->string('product_video')->nullable();
            $table->text('description')->nullable();
            $table->text('wash_care')->nullable();
            $table->text('search_keywords')->nullable();

            $table->text('fabric')->nullable();
            $table->text('pattern')->nullable();
            $table->text('sleeve')->nullable();
            $table->text('fit')->nullable();
            $table->text('ocacion')->nullable();
            $table->integer('stock')->default(0);
            $table->integer('sort')->default(0);


            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('meta_keywords')->nullable();

            $table->enum('is_featured', ['NO', 'YES']);
            $table->tinyInteger('status')->default(1); // 1 for active, 0 for inactive
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
