<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['appointments', 'grooming_bookings', 'pet_hotels', 'homecares'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->string('payment_status')->default('unpaid');
                $table->string('payment_method')->nullable();
                $table->string('payment_proof')->nullable();
            });
        }

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->text('description');
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        foreach (['appointments', 'grooming_bookings', 'pet_hotels', 'homecares'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn(['payment_status', 'payment_method', 'payment_proof']);
            });
        }
    }
};
