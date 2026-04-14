<?php

namespace App\Enums;

enum FinancialEntryStatus: string
{
    case EXPECTED = 'expected';
    case PENDING = 'pending';
    case PAID = 'paid';
    case CANCELED = 'canceled';

    public function label(): string
    {
        return match ($this) {
            self::EXPECTED => 'Previsto',
            self::PENDING => 'Pendente',
            self::PAID => 'Pago',
            self::CANCELED => 'Cancelado',
        };
    }
}
