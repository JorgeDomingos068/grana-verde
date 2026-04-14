<?php

namespace App\Enums;

enum ClientMonthlyPaymentStatus: string
{
    case PENDING = 'pending';
    case PAID = 'paid';
    case NOT_CHARGED = 'not_charged';
    case CANCELED = 'canceled';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pendente',
            self::PAID => 'Pago',
            self::NOT_CHARGED => 'Não cobrado',
            self::CANCELED => 'Cancelado',
        };
    }
}
