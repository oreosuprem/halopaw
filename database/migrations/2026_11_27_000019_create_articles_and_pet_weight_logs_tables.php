<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('articles')) {
            Schema::create('articles', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('category', 60);
                $table->string('target_species', 60)->nullable();
                $table->string('summary', 320);
                $table->text('content');
                $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('related_product_id')->nullable()->constrained('products')->nullOnDelete();
                $table->boolean('is_published')->default(true);
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('pet_weight_logs')) {
            Schema::create('pet_weight_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pet_id')->constrained('pets')->cascadeOnDelete();
                $table->decimal('weight_kg', 6, 2);
                $table->date('recorded_at');
                $table->string('notes', 255)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pet_weight_logs');
        Schema::dropIfExists('articles');
    }
};
