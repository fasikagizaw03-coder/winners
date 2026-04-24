<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kpi_values', function (Blueprint $table) {
            $table->dropUnique('kpi_values_user_kpi_date_unique');
            $table->boolean('is_weekly_plan')->default(false)->after('entry_date');
            $table->unique(
                ['user_id', 'kpi_definition_id', 'entry_date', 'is_weekly_plan'],
                'kpi_values_user_kpi_date_plan_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('kpi_values', function (Blueprint $table) {
            $table->dropUnique('kpi_values_user_kpi_date_plan_unique');
            $table->dropColumn('is_weekly_plan');
            $table->unique(['user_id', 'kpi_definition_id', 'entry_date'], 'kpi_values_user_kpi_date_unique');
        });
    }
};
