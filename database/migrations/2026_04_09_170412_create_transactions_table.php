<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('description'); // O que é a transação (ex: Salário, Aluguel)
            $table->decimal('amount', 10, 2); // O valor em dinheiro
            $table->enum('type', ['income', 'expense']); // 'income' para entrada, 'expense' para saída
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

