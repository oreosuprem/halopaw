<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('distance_km', 6, 2)->nullable();
        });

        Schema::table('homecares', function (Blueprint $table) {
            $table->decimal('distance_km', 6, 2)->nullable();
        });

        Schema::table('medical_records', function (Blueprint $table) {
            $table->foreignId('prescription_product_id')->nullable()->constrained('products')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('distance_km');
        });

        Schema::table('homecares', function (Blueprint $table) {
            $table->dropColumn('distance_km');
        });

        Schema::table('medical_records', function (Blueprint $table) {
            $table->dropConstrainedForeignId('prescription_product_id');
        });
    }
};
