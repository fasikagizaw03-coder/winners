<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpiDefinition extends Model
{
    protected $fillable = [
        'company_id',
        'name',
        'kpi_section_id',
        'code',
        'unit',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Group label for week entry / reports (from related section).
     */
    public function getSectionAttribute(): ?string
    {
        return $this->kpiSection?->name;
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function kpiSection(): BelongsTo
    {
        return $this->belongsTo(KpiSection::class);
    }

    public function kpiValues(): HasMany
    {
        return $this->hasMany(KpiValue::class);
    }
}
