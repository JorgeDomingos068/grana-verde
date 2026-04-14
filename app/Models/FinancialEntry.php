<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialEntry extends Model
{
    protected $table = 'financial_entries';

    protected $fillable = [
        'company_id',
        'type',
        'origin',
        'origin_id',
        'description',
        'amount',
        'entry_date',
        'status',
    ];

    protected $casts = [
        'origin_id' => 'integer',
        'amount' => 'decimal:2',
        'entry_date' => 'date',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
}
