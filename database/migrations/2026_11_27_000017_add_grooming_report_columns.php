<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grooming_bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('grooming_bookings', 'grooming_checklist')) {
                $table->json('grooming_checklist')->nullable()->after('notes');
            }
            if (! Schema::hasColumn('grooming_bookings', 'groomer_notes')) {
                $table->text('groomer_notes')->nullable()->after('grooming_checklist');
            }
            if (! Schema::hasColumn('grooming_bookings', 'before_photo')) {
                $table->string('before_photo')->nullable()->after('groomer_notes');
            }
            if (! Schema::hasColumn('grooming_bookings', 'after_photo')) {
                $table->string('after_photo')->nullable()->after('before_photo');
            }
        });

        Schema::table('medical_records', function (Blueprint $table) {
            if (! Schema::hasColumn('medical_records', 'reminder_sent_at')) {
                $table->timestamp('reminder_sent_at')->nullable()->after('next_visit_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('grooming_bookings', function (Blueprint $table) {
            $cols = array_filter(
                ['grooming_checklist', 'groomer_notes', 'before_photo', 'after_photo'],
                fn ($c) => Schema::hasColumn('grooming_bookings', $c)
            );
            if ($cols) {
                $table->dropColumn(array_values($cols));
            }
        });

        Schema::table('medical_records', function (Blueprint $table) {
            if (Schema::hasColumn('medical_records', 'reminder_sent_at')) {
                $table->dropColumn('reminder_sent_at');
            }
        });
    }
};
