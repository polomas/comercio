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
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('name_es', 100)->nullable(); // Nombre en español
            $table->string('iso2', 2)->nullable()->index(); // Código ISO 2 letras (US, MX)
            $table->string('iso3', 3)->nullable()->index(); // Código ISO 3 letras (USA, MEX)
            $table->string('phone_code', 10)->nullable(); // +1, +52, etc.
            $table->string('currency', 10)->nullable(); // USD, MXN, EUR
            $table->string('currency_symbol', 10)->nullable(); // $, €, £
            $table->string('region', 50)->nullable(); // América, Europa
            $table->string('subregion', 50)->nullable(); // América del Sur, Caribe
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 10, 8)->nullable();
            $table->string('emoji', 10)->nullable(); // 🇺🇸, 🇲🇽
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            // Índices mejorados
            $table->index(['iso2', 'is_active']);
            $table->index(['iso3', 'is_active']);
            $table->index(['region', 'subregion']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
