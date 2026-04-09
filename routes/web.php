<?php

use Illuminate\Support\Facades\Route;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// Login e Logout
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::post('/login', function (Request $request) {
    $credentials = $request->validate(['email' => 'required|email', 'password' => 'required']);
    if (Auth::attempt($credentials)) { $request->session()->regenerate(); return redirect()->intended('/'); }
    return back()->withErrors(['email' => 'Credenciais inválidas.']);
});
Route::post('/logout', function (Request $request) {
    Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect('/login');
});

// Rotas Protegidas
Route::middleware('auth')->group(function () {
    // 1. Listagem
    Route::get('/', function () {
        $transactions = Transaction::orderBy('created_at', 'desc')->get();
        return view('transactions.index', compact('transactions'));
    });

    // 2. Criar (Tela e Salvar)
    Route::get('/transactions/create', function () { return view('transactions.create'); });
    Route::post('/transactions', function (Request $request) {
        $data = $request->validate([
            'description' => 'required|string',
            'amount' => 'required|numeric',
            'type' => 'required|in:income,expense',
            'cpf' => 'required|string',
            'status' => 'required|in:processing,approved,denied',
            'document' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);
        if ($request->hasFile('document')) { $data['document_path'] = $request->file('document')->store('documents', 'public'); }
        Transaction::create($data);
        return redirect('/')->with('success', 'Transação cadastrada!');
    });

    // 3. Ver Detalhes
    Route::get('/transactions/{id}', function ($id) {
        $transaction = Transaction::findOrFail($id);
        return view('transactions.show', compact('transaction'));
    });

    // 4. Editar (Tela e Atualizar)
    Route::get('/transactions/{id}/edit', function ($id) {
        $transaction = Transaction::findOrFail($id);
        return view('transactions.edit', compact('transaction'));
    });
    Route::put('/transactions/{id}', function (Request $request, $id) {
        $transaction = Transaction::findOrFail($id);
        $data = $request->validate([
            'description' => 'required|string',
            'amount' => 'required|numeric',
            'type' => 'required|in:income,expense',
            'cpf' => 'required|string',
            'status' => 'required|in:processing,approved,denied',
        ]);
        $transaction->update($data);
        return redirect('/')->with('success', 'Transação atualizada!');
    });

    // 5. Excluir
    Route::delete('/transactions/{id}', function ($id) {
        Transaction::findOrFail($id)->delete();
        return redirect('/')->with('success', 'Transação excluída!');
    });
});



