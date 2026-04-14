<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expense_occurrences', function (Blueprint $table) {
            $table->comment('Ocorrências mensais ou parcelas das despesas');

            $table->id()->comment('ID da ocorrência da despesa');
            $table->unsignedBigInteger('expense_id')->comment('ID da despesa principal');
            $table->date('reference_month')->comment('Mês de referência da ocorrência, preferencialmente o primeiro dia do mês');
            $table->unsignedInteger('installment_number')->nullable()->comment('Número da parcela atual, quando aplicável');
            $table->unsignedInteger('installments_total')->nullable()->comment('Quantidade total de parcelas, quando aplicável');
            $table->decimal('amount', 12, 2)->default(0)->comment('Valor da ocorrência da despesa');
            $table->date('due_date')->nullable()->comment('Data de vencimento da ocorrência');
            $table->enum('status', ['pending', 'paid', 'canceled'])
                ->default('pending')
                ->comment('Status: pending = pendente, paid = pago, canceled = cancelado');
            $table->dateTime('payment_date')->nullable()->comment('Data de pagamento da ocorrência');
            $table->text('notes')->nullable()->comment('Observações da ocorrência');
            $table->timestamp('created_at')->nullable()->comment('Data de criação do registro');
            $table->timestamp('updated_at')->nullable()->comment('Data da última atualização do registro');

            $table->unique(['expense_id', 'reference_month'], 'ux_expense_occurrences_expense_month');
            $table->index('due_date');

            $table->foreign('expense_id')
                ->references('id')
                ->on('expenses')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expense_occurrences');
    }
};
