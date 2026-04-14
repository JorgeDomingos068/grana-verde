<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Expense extends Model
{
    protected $table = 'expenses';

    protected $fillable = [
        'company_id',
        'expense_category_id',
        'expense_category_name_snapshot',
        'description',
        'type',
        'default_amount',
        'start_date',
        'end_date',
        'installments_count',
        'due_day',
        'status',
        'notes',
    ];

    protected $casts = [
        'default_amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'installments_count' => 'integer',
        'due_day' => 'integer',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function occurrences(): HasMany
    {
        return $this->hasMany(ExpenseOccurrence::class, 'expense_id');
    }
}
