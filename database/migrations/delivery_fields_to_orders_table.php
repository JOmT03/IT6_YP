<?php
// database/migrations/2026_05_04_000002_add_delivery_fields_to_orders_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add phone to users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
        });

        // Add delivery fields to orders table
        Schema::table('orders', function (Blueprint $table) {
            $table->string('customer_name')->nullable()->after('user_id');
            $table->string('phone')->nullable()->after('customer_name');
            $table->text('address')->nullable()->after('phone');
            $table->string('payment_method')->default('Cash on Delivery')->after('address');
            $table->string('delivery_time')->default('ASAP')->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('phone');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['customer_name', 'phone', 'address', 'payment_method', 'delivery_time']);
        });
    }
};