<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->comment('Cadastro mestre das despesas');

            $table->id()->comment('ID da despesa');
            $table->unsignedBigInteger('company_id')->comment('ID da empresa');
            $table->unsignedBigInteger('expense_category_id')->nullable()->comment('ID da categoria da despesa');
            $table->string('expense_category_name_snapshot', 100)->nullable()->comment('Nome da categoria salvo no momento do lançamento');
            $table->string('description', 255)->comment('Descrição da despesa');
            $table->enum('type', ['one_off', 'recurring', 'installment'])
                ->comment('Tipo da despesa: one_off = avulsa, recurring = recorrente, installment = parcelada');
            $table->decimal('default_amount', 12, 2)->default(0)->comment('Valor padrão da despesa');
            $table->date('start_date')->comment('Data de início da despesa');
            $table->date('end_date')->nullable()->comment('Data final da despesa, quando aplicável');
            $table->unsignedInteger('installments_count')->nullable()->comment('Quantidade total de parcelas, quando for despesa parcelada');
            $table->unsignedTinyInteger('due_day')->nullable()->comment('Dia padrão de vencimento da despesa');
            $table->enum('status', ['active', 'ended', 'canceled'])
                ->default('active')
                ->comment('Status da despesa: active = ativa, ended = encerrada, canceled = cancelada');
            $table->text('notes')->nullable()->comment('Observações da despesa');
            $table->timestamp('created_at')->nullable()->comment('Data de criação do registro');
            $table->timestamp('updated_at')->nullable()->comment('Data da última atualização do registro');

            $table->index(['company_id', 'type']);
            $table->index('expense_category_id');

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->cascadeOnDelete();

            $table->foreign('expense_category_id')
                ->references('id')
                ->on('expense_categories')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
