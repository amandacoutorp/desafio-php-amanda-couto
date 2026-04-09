<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Detalhes da Transação</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <h1 class="text-2xl font-bold">Detalhes da Transação</h1>
            <a href="/" class="text-gray-500 hover:text-black">← Voltar</a>
        </div>
        <div class="space-y-4">
            <p><strong>Descrição:</strong> <?php echo e($transaction->description); ?></p>
            <p><strong>Valor:</strong> R$ <?php echo e(number_format($transaction->amount, 2, ',', '.' )); ?></p>
            <p><strong>CPF:</strong> <?php echo e($transaction->cpf); ?></p>
            <p><strong>Tipo:</strong> <?php echo e($transaction->type == 'income' ? 'Entrada' : 'Saída'); ?></p>
            <p><strong>Status:</strong> <?php echo e(ucfirst($transaction->status)); ?></p>
            <p><strong>Data:</strong> <?php echo e($transaction->created_at->format('d/m/Y H:i')); ?></p>
            <?php if($transaction->document_path): ?>
                <p><strong>Documento:</strong> <a href="<?php echo e(asset('storage/' . $transaction->document_path)); ?>" target="_blank" class="text-blue-600 underline">Ver Arquivo</a></p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\Projetos\Desafiophp\resources\views/transactions/show.blade.php ENDPATH**/ ?>