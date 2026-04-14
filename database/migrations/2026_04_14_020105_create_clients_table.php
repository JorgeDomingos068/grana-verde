<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->comment('Clientes da empresa');

            $table->id()->comment('ID do cliente');
            $table->unsignedBigInteger('company_id')->comment('ID da empresa');
            $table->string('name', 150)->comment('Nome do cliente');
            $table->string('email', 150)->nullable()->comment('E-mail do cliente');
            $table->string('phone', 30)->nullable()->comment('Telefone do cliente');
            $table->decimal('monthly_amount', 12, 2)
                ->default(0)
                ->comment('Valor mensal contratado pelo cliente');
            $table->unsignedTinyInteger('due_day')
                ->default(10)
                ->comment('Dia padrão de vencimento da mensalidade');
            $table->date('start_date')->comment('Data de início do cliente');
            $table->enum('status', ['active', 'inactive'])
                ->default('active')
                ->comment('Status do cliente: active = ativo, inactive = inativo');
            $table->timestamp('created_at')->nullable()->comment('Data de criação do registro');
            $table->timestamp('updated_at')->nullable()->comment('Data da última atualização do registro');

            $table->index('company_id');

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
