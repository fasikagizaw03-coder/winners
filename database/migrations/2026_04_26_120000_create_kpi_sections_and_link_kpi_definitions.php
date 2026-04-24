<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['company_id', 'name']);
        });

        Schema::table('kpi_definitions', function (Blueprint $table) {
            $table->foreignId('kpi_section_id')->nullable()->after('name')->constrained('kpi_sections')->nullOnDelete();
        });

        $pairs = DB::table('kpi_definitions')
            ->whereNotNull('section')
            ->where('section', '!=', '')
            ->select('company_id', 'section')
            ->distinct()
            ->get();

        $idsByKey = [];

        foreach ($pairs as $pair) {
            $key = $pair->company_id.'|'.$pair->section;
            if (isset($idsByKey[$key])) {
                continue;
            }
            $maxOrder = (int) DB::table('kpi_sections')->where('company_id', $pair->company_id)->max('sort_order');
            $idsByKey[$key] = DB::table('kpi_sections')->insertGetId([
                'company_id' => $pair->company_id,
                'name' => $pair->section,
                'sort_order' => $maxOrder + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $definitions = DB::table('kpi_definitions')->select('id', 'company_id', 'section')->get();
        foreach ($definitions as $def) {
            if ($def->section === null || $def->section === '') {
                continue;
            }
            $key = $def->company_id.'|'.$def->section;
            if (! isset($idsByKey[$key])) {
                continue;
            }
            DB::table('kpi_definitions')->where('id', $def->id)->update([
                'kpi_section_id' => $idsByKey[$key],
            ]);
        }

        Schema::table('kpi_definitions', function (Blueprint $table) {
            $table->dropColumn('section');
        });
    }

    public function down(): void
    {
        Schema::table('kpi_definitions', function (Blueprint $table) {
            $table->string('section', 150)->nullable()->after('name');
        });

        $defs = DB::table('kpi_definitions')
            ->join('kpi_sections', 'kpi_definitions.kpi_section_id', '=', 'kpi_sections.id')
            ->select('kpi_definitions.id', 'kpi_sections.name as section_name')
            ->get();

        foreach ($defs as $row) {
            DB::table('kpi_definitions')->where('id', $row->id)->update([
                'section' => $row->section_name,
            ]);
        }

        Schema::table('kpi_definitions', function (Blueprint $table) {
            $table->dropForeign(['kpi_section_id']);
            $table->dropColumn('kpi_section_id');
        });

        Schema::dropIfExists('kpi_sections');
    }
};
