<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('specialization');
            $table->string('sip_number')->nullable();
            $table->unsignedInteger('experience_years')->default(3);
            $table->string('education')->nullable();
            $table->text('bio')->nullable();
            $table->string('schedule_days')->default('Senin - Sabtu');
            $table->string('schedule_hours')->default('09:00 - 17:00');
            $table->unsignedInteger('consultation_fee')->default(50000);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_profiles');
    }
};
