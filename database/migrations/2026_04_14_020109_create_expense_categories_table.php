<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expense_categories', function (Blueprint $table) {
            $table->comment('Categorias de despesas');

            $table->id()->comment('ID da categoria de despesa');
            $table->unsignedBigInteger('company_id')->nullable()->comment('ID da empresa; nulo indica categoria padrão/global');
            $table->string('name', 100)->comment('Nome da categoria de despesa');
            $table->boolean('is_default')->default(false)->comment('Indica se é uma categoria padrão do sistema');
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
        Schema::dropIfExists('expense_categories');
    }
};
