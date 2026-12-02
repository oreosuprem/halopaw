<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['orders', 'appointments', 'grooming_bookings', 'pet_hotels', 'homecares'];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->string('payment_reference')->nullable();
                $table->string('payment_channel')->nullable();
                $table->timestamp('payment_due_at')->nullable();
                $table->unsignedBigInteger('paid_amount')->default(0);
                $table->boolean('is_dp')->default(false);
                $table->string('payment_rejection_reason')->nullable();
                $table->string('refund_status')->nullable();
                $table->unsignedBigInteger('refund_amount')->default(0);
            });
        }
    }

    public function down(): void
    {
        $tables = ['orders', 'appointments', 'grooming_bookings', 'pet_hotels', 'homecares'];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn([
                    'payment_reference',
                    'payment_channel',
                    'payment_due_at',
                    'paid_amount',
                    'is_dp',
                    'payment_rejection_reason',
                    'refund_status',
                    'refund_amount',
                ]);
            });
        }
    }
};
