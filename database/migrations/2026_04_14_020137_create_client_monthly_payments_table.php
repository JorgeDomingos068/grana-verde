<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_monthly_payments', function (Blueprint $table) {
            $table->comment('Mensalidades dos clientes por mês de referência');

            $table->id()->comment('ID da mensalidade do cliente');
            $table->unsignedBigInteger('client_id')->comment('ID do cliente');
            $table->date('reference_month')->comment('Mês de referência da mensalidade, preferencialmente o primeiro dia do mês');
            $table->decimal('amount', 12, 2)->default(0)->comment('Valor da mensalidade no período');
            $table->date('due_date')->nullable()->comment('Data de vencimento da mensalidade');
            $table->enum('status', ['pending', 'paid', 'not_charged', 'canceled'])
                ->default('pending')
                ->comment('Status: pending = pendente, paid = pago, not_charged = não cobrado, canceled = cancelado');
            $table->dateTime('payment_date')->nullable()->comment('Data em que a mensalidade foi paga');
            $table->text('notes')->nullable()->comment('Observações da mensalidade');
            $table->timestamp('created_at')->nullable()->comment('Data de criação do registro');
            $table->timestamp('updated_at')->nullable()->comment('Data da última atualização do registro');

            $table->unique(['client_id', 'reference_month'], 'ux_client_monthly_payments_client_month');

            $table->foreign('client_id')
                ->references('id')
                ->on('clients')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_monthly_payments');
    }
};
