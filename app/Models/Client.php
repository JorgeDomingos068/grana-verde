<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $table = 'clients';

    protected $fillable = [
        'company_id',
        'name',
        'email',
        'phone',
        'monthly_amount',
        'due_day',
        'start_date',
        'status',
    ];

    protected $casts = [
        'monthly_amount' => 'decimal:2',
        'due_day' => 'integer',
        'start_date' => 'date',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function monthlyPayments(): HasMany
    {
        return $this->hasMany(ClientMonthlyPayment::class, 'client_id');
    }

    public function oneOffServices(): HasMany
    {
        return $this->hasMany(OneOffService::class, 'client_id');
    }
}
