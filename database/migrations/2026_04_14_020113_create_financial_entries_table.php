<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_entries', function (Blueprint $table) {
            $table->comment('Lançamentos financeiros consolidados');

            $table->id()->comment('ID do lançamento financeiro');
            $table->unsignedBigInteger('company_id')->comment('ID da empresa');
            $table->enum('type', ['income', 'expense'])
                ->comment('Tipo do lançamento: income = receita, expense = despesa');
            $table->enum('origin', [
                'client_monthly_payment',
                'one_off_service',
                'expense_occurrence',
                'partner_pro_labor',
                'strategic_cash_movement',
                'manual_adjustment',
            ])->comment('Origem do lançamento: client_monthly_payment = mensalidade de cliente, one_off_service = serviço avulso, expense_occurrence = ocorrência de despesa, partner_pro_labor = pró-labore de sócio, strategic_cash_movement = movimentação do caixa estratégico, manual_adjustment = ajuste manual');
            $table->unsignedBigInteger('origin_id')->nullable()->comment('ID do registro de origem na tabela correspondente');
            $table->string('description', 255)->comment('Descrição do lançamento financeiro');
            $table->decimal('amount', 12, 2)->default(0)->comment('Valor do lançamento');
            $table->date('entry_date')->comment('Data do lançamento financeiro');
            $table->enum('status', ['expected', 'pending', 'paid', 'canceled'])
                ->default('pending')
                ->comment('Status: expected = previsto, pending = pendente, paid = pago, canceled = cancelado');
            $table->timestamp('created_at')->nullable()->comment('Data de criação do registro');
            $table->timestamp('updated_at')->nullable()->comment('Data da última atualização do registro');

            $table->index(['company_id', 'type'], 'idx_financial_entries_company_type');
            $table->index(['origin', 'origin_id'], 'idx_financial_entries_origin');
            $table->index('entry_date', 'idx_financial_entries_entry_date');

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_entries');
    }
};
