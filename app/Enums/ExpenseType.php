<?php

namespace App\Enums;

enum ExpenseType: string
{
    case ONE_OFF = 'one_off';
    case RECURRING = 'recurring';
    case INSTALLMENT = 'installment';

    public function label(): string
    {
        return match ($this) {
            self::ONE_OFF => 'Avulsa',
            self::RECURRING => 'Recorrente',
            self::INSTALLMENT => 'Parcelada',
        };
    }
}
