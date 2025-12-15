<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('user_type', ['Customer', 'Vendor'])->default('Customer')->after('password');
            $table->tinyInteger('status')->unsigned()->default(1)->after('user_type');
            $table->string('address_line_1')->nullable()->after('status');
            $table->string('address_line_2')->nullable()->after('address_line_1');
            $table->string('city')->nullable()->after('address_line_2');
            $table->string('province')->nullable()->after('city');
            $table->string('postcode', 20)->nullable()->after('province');
            $table->string('country')->default('ECUADOR')->after('postcode');
            $table->string('phone', 20)->nullable()->after('country');
            $table->string('company')->nullable()->after('phone');
            $table->boolean('is_admin')->default(false)->after('company');

            $table->index(['user_type', 'status']);
            $table->index(['province', 'city']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'user_type',
                'status',
                'address_line_1',
                'address_line_2',
                'city',
                'province',
                'postcode',
                'country',
                'phone',
                'company',
                'is_admin'
            ]);
            $table->dropIndex(['user_type', 'status']);
            $table->dropIndex(['province', 'city']);
        });
    }
};
