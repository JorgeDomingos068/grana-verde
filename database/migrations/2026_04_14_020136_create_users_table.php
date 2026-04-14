<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->comment('Usuários do sistema vinculados a uma empresa');

            $table->id()->comment('ID do usuário');
            $table->unsignedBigInteger('company_id')->comment('ID da empresa à qual o usuário pertence');
            $table->string('name', 150)->comment('Nome do usuário');
            $table->string('email', 150)->unique()->comment('E-mail do usuário');
            $table->string('password')->comment('Senha criptografada do usuário');
            $table->boolean('is_owner')->default(false)->comment('Indica se o usuário é proprietário/responsável principal');
            $table->rememberToken()->comment('Token para funcionalidade lembrar acesso');
            $table->timestamp('email_verified_at')->nullable()->comment('Data de verificação do e-mail');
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
        Schema::dropIfExists('users');
    }
};
