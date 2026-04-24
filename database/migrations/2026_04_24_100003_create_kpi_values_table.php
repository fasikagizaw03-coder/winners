<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('kpi_definition_id')->constrained()->cascadeOnDelete();
            $table->date('entry_date');
            $table->decimal('value', 14, 2)->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'kpi_definition_id', 'entry_date'], 'kpi_values_user_kpi_date_unique');
            $table->index(['company_id', 'entry_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_values');
    }
};
