<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('one_off_services', function (Blueprint $table) {
            $table->comment('Serviços avulsos da empresa');

            $table->id()->comment('ID do serviço avulso');
            $table->unsignedBigInteger('company_id')->comment('ID da empresa');
            $table->unsignedBigInteger('client_id')->nullable()->comment('ID do cliente vinculado ao serviço, se houver');
            $table->string('client_name_snapshot', 150)->nullable()->comment('Nome do cliente salvo no momento do lançamento');
            $table->unsignedBigInteger('service_type_id')->nullable()->comment('ID do tipo de serviço');
            $table->string('service_type_name', 100)->comment('Nome do tipo de serviço salvo no momento do lançamento');
            $table->text('description')->nullable()->comment('Descrição do serviço avulso');
            $table->decimal('amount', 12, 2)->default(0)->comment('Valor do serviço avulso');
            $table->date('service_date')->comment('Data de realização ou lançamento do serviço');
            $table->enum('status', ['pending', 'paid', 'canceled'])
                ->default('pending')
                ->comment('Status: pending = pendente, paid = pago, canceled = cancelado');
            $table->dateTime('payment_date')->nullable()->comment('Data de pagamento do serviço');
            $table->timestamp('created_at')->nullable()->comment('Data de criação do registro');
            $table->timestamp('updated_at')->nullable()->comment('Data da última atualização do registro');

            $table->index(['company_id', 'service_date']);

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->cascadeOnDelete();

            $table->foreign('client_id')
                ->references('id')
                ->on('clients')
                ->nullOnDelete();

            $table->foreign('service_type_id')
                ->references('id')
                ->on('service_types')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('one_off_services');
    }
};
