<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinic_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category'); // pemeriksaan, grooming, vaksinasi, steril, scaling, homecare, pet_hotel
            $table->text('description')->nullable();
            $table->unsignedInteger('price');
            $table->unsignedInteger('duration_minutes')->default(30);
            $table->string('icon')->default('bi-heart-pulse');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pet_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('clinic_services')->nullOnDelete();
            $table->string('service_type')->default('Pemeriksaan Umum'); // Pemeriksaan Umum, Vaksinasi, Steril, Scaling
            $table->date('appointment_date');
            $table->string('appointment_time');
            $table->text('complaint')->nullable();
            $table->unsignedInteger('total_fee')->default(100000);
            $table->string('status')->default('pending'); // pending, confirmed, in_progress, completed, cancelled
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('grooming_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pet_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('clinic_services')->nullOnDelete();
            $table->string('package_name');
            $table->date('booking_date');
            $table->string('booking_time');
            $table->text('notes')->nullable();
            $table->unsignedInteger('total_fee');
            $table->string('status')->default('pending'); // pending, confirmed, in_progress, completed, cancelled
            $table->timestamps();
        });

        Schema::create('pet_hotels', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pet_id')->constrained()->cascadeOnDelete();
            $table->string('room_type'); // Standard, Deluxe, VIP Suite
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->unsignedInteger('nights')->default(1);
            $table->unsignedInteger('price_per_night');
            $table->unsignedInteger('total_fee');
            $table->text('feeding_instructions')->nullable();
            $table->text('special_requests')->nullable();
            $table->string('status')->default('pending'); // pending, confirmed, checked_in, checked_out, cancelled
            $table->timestamps();
        });

        Schema::create('homecares', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pet_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained('clinic_services')->nullOnDelete();
            $table->string('service_name');
            $table->date('visit_date');
            $table->string('visit_time');
            $table->text('address');
            $table->string('phone');
            $table->text('notes')->nullable();
            $table->unsignedInteger('total_fee')->default(150000);
            $table->string('status')->default('pending'); // pending, confirmed, on_the_way, completed, cancelled
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homecares');
        Schema::dropIfExists('pet_hotels');
        Schema::dropIfExists('grooming_bookings');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('clinic_services');
    }
};
