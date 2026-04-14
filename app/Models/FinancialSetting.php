<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialSetting extends Model
{
    protected $table = 'financial_settings';

    protected $fillable = [
        'company_id',
        'default_strategic_cash_percentage',
    ];

    protected $casts = [
        'default_strategic_cash_percentage' => 'decimal:2',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
}
