<?php

namespace App\Enums;

enum StrategicCashMovementType: string
{
    case INFLOW = 'inflow';
    case OUTFLOW = 'outflow';
    case ADJUSTMENT = 'adjustment';

    public function label(): string
    {
        return match ($this) {
            self::INFLOW => 'Entrada',
            self::OUTFLOW => 'Saída',
            self::ADJUSTMENT => 'Ajuste',
        };
    }
}
