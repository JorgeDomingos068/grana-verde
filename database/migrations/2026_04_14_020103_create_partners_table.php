<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partners', function (Blueprint $table) {
            $table->comment('Sócios da empresa');

            $table->id()->comment('ID do sócio');
            $table->unsignedBigInteger('company_id')->comment('ID da empresa');
            $table->string('name', 150)->comment('Nome do sócio');
            $table->decimal('equity_percentage', 5, 2)
                ->default(0)
                ->comment('Percentual societário do sócio');
            $table->decimal('monthly_pro_labor', 12, 2)
                ->default(0)
                ->comment('Valor padrão mensal do pró-labore do sócio');
            $table->enum('status', ['active', 'inactive'])
                ->default('active')
                ->comment('Status do sócio: active = ativo, inactive = inativo');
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
        Schema::dropIfExists('partners');
    }
};
