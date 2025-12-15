<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('order_id')->nullable()->constrained()->onDelete('cascade');

            // Usar unsignedBigInteger en lugar de foreignId para mayor control
            $table->unsignedBigInteger('wallet_credit_id')->nullable();

            $table->decimal('amount', 10, 2);
            $table->enum('type', ['purchase', 'credit', 'refund'])->default('credit');
            $table->string('description');
            $table->enum('status', ['pending', 'completed', 'failed'])->default('completed');
            $table->timestamps();
        });

        // Agregar la foreign key después de crear la tabla (con verificación)
        Schema::table('wallet_transactions', function (Blueprint $table) {
            // Verificar que la tabla wallet_credits existe antes de crear la FK
            if (Schema::hasTable('wallet_credits')) {
                $table->foreign('wallet_credit_id')
                    ->references('id')
                    ->on('wallet_credits')
                    ->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropForeign(['wallet_credit_id']);
        });

        Schema::dropIfExists('wallet_transactions');
    }
};
