<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->comment('Empresas');

            $table->id()->comment('ID da empresa');
            $table->string('name', 150)->comment('Nome da empresa');
            $table->string('slug', 150)->unique()->comment('Slug único da empresa');
            $table->string('email', 150)->nullable()->comment('E-mail da empresa');
            $table->string('phone', 30)->nullable()->comment('Telefone da empresa');
            $table->timestamp('created_at')->nullable()->comment('Data de criação do registro');
            $table->timestamp('updated_at')->nullable()->comment('Data da última atualização do registro');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
