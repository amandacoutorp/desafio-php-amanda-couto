<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // Listar todas as transações
    public function index()
    {
        return Transaction::all();
    }

    // Criar uma nova transação
    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'type' => 'required|in:income,expense',
        ]);

        return Transaction::create($validated);
    }

    // Mostrar uma transação específica
    public function show(Transaction $transaction)
    {
        return $transaction;
    }

    // Atualizar uma transação
    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'description' => 'string|max:255',
            'amount' => 'numeric',
            'type' => 'in:income,expense',
        ]);

        $transaction->update($validated);
        return $transaction;
    }

    // Deletar uma transação
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return response()->noContent();
    }
}
