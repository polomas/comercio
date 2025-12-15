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
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->nullable(); // USD, EUR, GBP
            $table->string('symbol', 10)->nullable(); // $, €, £
            $table->string('name')->nullable(); // Brithish Pound
            $table->decimal('rate', 16, 8)->default(1); // Relative to base (USD)
            $table->tinyInteger('status')->default(1); // 1 acitive, 0 inactive
            $table->boolean('is_base')->default(false); //only one true
            $table->string('flag', 64)->nullable(); // in.png ds.png
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};
