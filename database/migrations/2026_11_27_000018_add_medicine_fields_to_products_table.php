<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'target_species')) {
                $table->string('target_species', 80)->nullable()->after('weight_grams');
            }
            if (! Schema::hasColumn('products', 'dosage_info')) {
                $table->string('dosage_info', 255)->nullable()->after('target_species');
            }
            if (! Schema::hasColumn('products', 'requires_prescription')) {
                $table->boolean('requires_prescription')->default(false)->after('dosage_info');
            }
            if (! Schema::hasColumn('products', 'expired_at')) {
                $table->date('expired_at')->nullable()->after('requires_prescription');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $cols = array_filter(
                ['target_species', 'dosage_info', 'requires_prescription', 'expired_at'],
                fn ($c) => Schema::hasColumn('products', $c)
            );
            if ($cols) {
                $table->dropColumn(array_values($cols));
            }
        });
    }
};
