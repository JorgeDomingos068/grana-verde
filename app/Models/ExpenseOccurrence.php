<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpenseOccurrence extends Model
{
    protected $table = 'expense_occurrences';

    protected $fillable = [
        'expense_id',
        'reference_month',
        'installment_number',
        'installments_total',
        'amount',
        'due_date',
        'status',
        'payment_date',
        'notes',
    ];

    protected $casts = [
        'reference_month' => 'date',
        'installment_number' => 'integer',
        'installments_total' => 'integer',
        'amount' => 'decimal:2',
        'due_date' => 'date',
        'payment_date' => 'datetime',
    ];

    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class, 'expense_id');
    }
}
