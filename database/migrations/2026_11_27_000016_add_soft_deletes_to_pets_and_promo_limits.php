<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            if (! Schema::hasColumn('pets', 'deleted_at')) {
                $table->softDeletes();
            }
        });

        Schema::table('promotions', function (Blueprint $table) {
            if (! Schema::hasColumn('promotions', 'usage_limit')) {
                $table->unsignedInteger('usage_limit')->nullable()->after('min_purchase');
            }
            if (! Schema::hasColumn('promotions', 'used_count')) {
                $table->unsignedInteger('used_count')->default(0)->after('usage_limit');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            if (Schema::hasColumn('pets', 'deleted_at')) {
                $table->dropSoftDeletes();
            }
        });

        Schema::table('promotions', function (Blueprint $table) {
            $cols = array_filter(['usage_limit', 'used_count'], fn ($c) => Schema::hasColumn('promotions', $c));
            if ($cols) {
                $table->dropColumn(array_values($cols));
            }
        });
    }
};
