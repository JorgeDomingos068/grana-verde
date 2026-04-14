<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_types', function (Blueprint $table) {
            $table->comment('Tipos de serviços avulsos');

            $table->id()->comment('ID do tipo de serviço');
            $table->unsignedBigInteger('company_id')->nullable()->comment('ID da empresa; nulo indica tipo padrão/global');
            $table->string('name', 100)->comment('Nome do tipo de serviço');
            $table->boolean('is_default')->default(false)->comment('Indica se é um tipo padrão do sistema');
            $table->timestamp('created_at')->nullable()->comment('Data de criação do registro');
            $table->timestamp('updated_at')->nullable()->comment('Data da última atualização do registro');

            $table->index('company_id');

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_types');
    }
};
