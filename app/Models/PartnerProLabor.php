<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartnerProLabor extends Model
{
    protected $table = 'partner_pro_labors';

    protected $fillable = [
        'partner_id',
        'reference_month',
        'amount',
        'status',
        'payment_date',
        'notes',
    ];

    protected $casts = [
        'reference_month' => 'date',
        'amount' => 'decimal:2',
        'payment_date' => 'datetime',
    ];

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class, 'partner_id');
    }
}
