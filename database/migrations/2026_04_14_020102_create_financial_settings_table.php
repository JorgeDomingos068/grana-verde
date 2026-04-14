<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_settings', function (Blueprint $table) {
            $table->comment('Configurações financeiras da empresa');

            $table->id()->comment('ID da configuração financeira');
            $table->unsignedBigInteger('company_id')->unique()->comment('ID da empresa');
            $table->decimal('default_strategic_cash_percentage', 5, 2)
                ->default(0)
                ->comment('Percentual padrão de separação para o caixa estratégico');
            $table->timestamp('created_at')->nullable()->comment('Data de criação do registro');
            $table->timestamp('updated_at')->nullable()->comment('Data da última atualização do registro');

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_settings');
    }
};
