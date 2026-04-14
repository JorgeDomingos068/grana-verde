<?php

namespace App\Enums;

enum FinancialEntryOrigin: string
{
    case CLIENT_MONTHLY_PAYMENT = 'client_monthly_payment';
    case ONE_OFF_SERVICE = 'one_off_service';
    case EXPENSE_OCCURRENCE = 'expense_occurrence';
    case PARTNER_PRO_LABOR = 'partner_pro_labor';
    case STRATEGIC_CASH_MOVEMENT = 'strategic_cash_movement';
    case MANUAL_ADJUSTMENT = 'manual_adjustment';

    public function label(): string
    {
        return match ($this) {
            self::CLIENT_MONTHLY_PAYMENT => 'Mensalidade de cliente',
            self::ONE_OFF_SERVICE => 'Serviço avulso',
            self::EXPENSE_OCCURRENCE => 'Ocorrência de despesa',
            self::PARTNER_PRO_LABOR => 'Pró-labore de sócio',
            self::STRATEGIC_CASH_MOVEMENT => 'Movimentação de caixa estratégico',
            self::MANUAL_ADJUSTMENT => 'Ajuste manual',
        };
    }
}
