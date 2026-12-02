<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('species'); // Kucing, Anjing, Kelinci, Burung, Lainnya
            $table->string('breed')->nullable();
            $table->string('gender')->default('Jantan');
            $table->unsignedInteger('age_years')->default(0);
            $table->unsignedInteger('age_months')->default(0);
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->string('color')->nullable();
            $table->text('allergy_notes')->nullable();
            $table->boolean('is_sterilized')->default(false);
            $table->string('photo')->nullable();
            $table->timestamps();
        });

        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained()->cascadeOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('record_type'); // Pemeriksaan, Vaksinasi, Steril, Scaling, Konsultasi
            $table->string('title');
            $table->text('diagnosis')->nullable();
            $table->text('treatment')->nullable();
            $table->text('prescription')->nullable();
            $table->string('vaccine_name')->nullable();
            $table->date('visit_date');
            $table->date('next_visit_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_records');
        Schema::dropIfExists('pets');
    }
};
