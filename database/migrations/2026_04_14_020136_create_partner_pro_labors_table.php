<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partner_pro_labors', function (Blueprint $table) {
            $table->comment('Lançamentos mensais de pró-labore dos sócios');

            $table->id()->comment('ID do lançamento de pró-labore');
            $table->unsignedBigInteger('partner_id')->comment('ID do sócio');
            $table->date('reference_month')->comment('Mês de referência, usando preferencialmente o primeiro dia do mês');
            $table->decimal('amount', 12, 2)->default(0)->comment('Valor do pró-labore no mês');
            $table->enum('status', ['pending', 'paid', 'canceled'])
                ->default('pending')
                ->comment('Status do pró-labore: pending = pendente, paid = pago, canceled = cancelado');
            $table->dateTime('payment_date')->nullable()->comment('Data em que o pró-labore foi pago');
            $table->text('notes')->nullable()->comment('Observações do lançamento');
            $table->timestamp('created_at')->nullable()->comment('Data de criação do registro');
            $table->timestamp('updated_at')->nullable()->comment('Data da última atualização do registro');

            $table->unique(['partner_id', 'reference_month'], 'ux_partner_pro_labors_partner_month');

            $table->foreign('partner_id')
                ->references('id')
                ->on('partners')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_pro_labors');
    }
};
