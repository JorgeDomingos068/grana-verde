<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientMonthlyPayment extends Model
{
    protected $table = 'client_monthly_payments';

    protected $fillable = [
        'client_id',
        'reference_month',
        'amount',
        'due_date',
        'status',
        'payment_date',
        'notes',
    ];

    protected $casts = [
        'reference_month' => 'date',
        'amount' => 'decimal:2',
        'due_date' => 'date',
        'payment_date' => 'datetime',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
