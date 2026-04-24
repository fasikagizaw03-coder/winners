<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KpiValue extends Model
{
    protected $fillable = [
        'company_id',
        'user_id',
        'kpi_definition_id',
        'entry_date',
        'is_weekly_plan',
        'value',
    ];

    protected function casts(): array
    {
        return [
            'entry_date' => 'date',
            'is_weekly_plan' => 'boolean',
            'value' => 'decimal:2',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kpiDefinition(): BelongsTo
    {
        return $this->belongsTo(KpiDefinition::class);
    }
}
