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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('type')->default('banner'); // slider, banner, promo, etc.
            $table->string('link')->nullable();
            $table->string('title')->nullable();
            $table->string('alt')->nullable();
            $table->integer('sort')->default(0);
            $table->tinyInteger('status')->default(1); // 1-active, 0-inactive
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};