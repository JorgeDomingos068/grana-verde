<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StrategicCashMovement extends Model
{
    protected $table = 'strategic_cash_movements';

    protected $fillable = [
        'company_id',
        'type',
        'origin',
        'amount',
        'movement_date',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'movement_date' => 'date',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
}
