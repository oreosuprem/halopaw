<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->string('payment_status')->default('unpaid');
            $table->string('payment_method')->nullable();
            $table->string('payment_proof')->nullable();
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

    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->dropColumn([
                'payment_status',
                'payment_method',
                'payment_proof',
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
};
