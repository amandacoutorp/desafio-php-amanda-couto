<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('cpf')->nullable();
            $table->string('document_path')->nullable();
            $table->enum('status', ['processing', 'approved', 'denied'])->default('processing');
            $table->softDeletes(); // Ativa o Soft Delete (Exclusão lógica)
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['cpf', 'document_path', 'status']);
            $table->dropSoftDeletes();
        });
    }
};
