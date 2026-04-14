<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('strategic_cash_movements', function (Blueprint $table) {
            $table->comment('Movimentações do caixa estratégico');

            $table->id()->comment('ID da movimentação do caixa estratégico');
            $table->unsignedBigInteger('company_id')->comment('ID da empresa');
            $table->enum('type', ['inflow', 'outflow', 'adjustment'])
                ->comment('Tipo da movimentação: inflow = entrada, outflow = saída, adjustment = ajuste');
            $table->enum('origin', [
                'opening_balance',
                'percentage_allocation',
                'manual_contribution',
                'withdrawal',
                'adjustment',
            ])->comment('Origem da movimentação: opening_balance = saldo inicial, percentage_allocation = separação percentual, manual_contribution = aporte manual, withdrawal = resgate, adjustment = ajuste');
            $table->decimal('amount', 12, 2)->default(0)->comment('Valor da movimentação');
            $table->date('movement_date')->comment('Data da movimentação');
            $table->text('notes')->nullable()->comment('Observações da movimentação');
            $table->timestamp('created_at')->nullable()->comment('Data de criação do registro');
            $table->timestamp('updated_at')->nullable()->comment('Data da última atualização do registro');

            $table->index(['company_id', 'movement_date'], 'idx_strategic_cash_movements_company_date');

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('strategic_cash_movements');
    }
};
