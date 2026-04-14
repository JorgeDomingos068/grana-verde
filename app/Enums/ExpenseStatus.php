<?php

namespace App\Enums;

enum ExpenseStatus: string
{
    case ACTIVE = 'active';
    case ENDED = 'ended';
    case CANCELED = 'canceled';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Ativa',
            self::ENDED => 'Encerrada',
            self::CANCELED => 'Cancelada',
        };
    }
}
