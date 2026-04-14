<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partner extends Model
{
    protected $table = 'partners';

    protected $fillable = [
        'company_id',
        'name',
        'equity_percentage',
        'monthly_pro_labor',
        'status',
    ];

    protected $casts = [
        'equity_percentage' => 'decimal:2',
        'monthly_pro_labor' => 'decimal:2',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function proLabors(): HasMany
    {
        return $this->hasMany(PartnerProLabor::class, 'partner_id');
    }
}
