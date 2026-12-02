<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $indexes = [
            'orders' => [['status', 'created_at'], ['user_id', 'created_at']],
            'appointments' => [['doctor_id', 'appointment_date', 'status'], ['user_id', 'appointment_date', 'status']],
            'grooming_bookings' => [['user_id', 'booking_date', 'status'], ['booking_date', 'booking_time', 'status']],
            'homecares' => [['user_id', 'visit_date', 'status']],
            'app_notifications' => [['user_id', 'is_read']],
            'reviews' => [['reviewable_type', 'reviewable_id']],
            'products' => [['is_active', 'is_featured'], ['category_id', 'is_active']],
        ];

        foreach ($indexes as $tableName => $colsList) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }
            foreach ($colsList as $cols) {
                try {
                    Schema::table($tableName, function (Blueprint $table) use ($cols) {
                        $table->index($cols);
                    });
                } catch (\Throwable) {
                    // Index may already exist on some engines
                }
            }
        }
    }

    public function down(): void
    {
        $indexes = [
            'orders' => [['status', 'created_at'], ['user_id', 'created_at']],
            'appointments' => [['doctor_id', 'appointment_date', 'status'], ['user_id', 'appointment_date', 'status']],
            'grooming_bookings' => [['user_id', 'booking_date', 'status'], ['booking_date', 'booking_time', 'status']],
            'homecares' => [['user_id', 'visit_date', 'status']],
            'app_notifications' => [['user_id', 'is_read']],
            'reviews' => [['reviewable_type', 'reviewable_id']],
            'products' => [['is_active', 'is_featured'], ['category_id', 'is_active']],
        ];

        foreach ($indexes as $tableName => $colsList) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }
            foreach ($colsList as $cols) {
                try {
                    Schema::table($tableName, function (Blueprint $table) use ($cols) {
                        $table->dropIndex($cols);
                    });
                } catch (\Throwable) {
                }
            }
        }
    }
};
