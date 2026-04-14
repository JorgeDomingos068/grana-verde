<?php

namespace App\Enums;

enum StrategicCashMovementOrigin: string
{
    case OPENING_BALANCE = 'opening_balance';
    case PERCENTAGE_ALLOCATION = 'percentage_allocation';
    case MANUAL_CONTRIBUTION = 'manual_contribution';
    case WITHDRAWAL = 'withdrawal';
    case ADJUSTMENT = 'adjustment';

    public function label(): string
    {
        return match ($this) {
            self::OPENING_BALANCE => 'Saldo inicial',
            self::PERCENTAGE_ALLOCATION => 'Separação percentual',
            self::MANUAL_CONTRIBUTION => 'Aporte manual',
            self::WITHDRAWAL => 'Resgate',
            self::ADJUSTMENT => 'Ajuste',
        };
    }
}
