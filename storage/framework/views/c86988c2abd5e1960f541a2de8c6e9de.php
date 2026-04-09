<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Transação</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6 border-b pb-4">
            <h1 class="text-2xl font-bold">Editar Transação</h1>
            <a href="/" class="text-gray-500 hover:text-black">← Voltar</a>
        </div>
        <form action="/transactions/<?php echo e($transaction->id); ?>" method="POST">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT' ); ?>
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="block text-sm font-medium">Descrição</label>
                    <input type="text" name="description" value="<?php echo e($transaction->description); ?>" class="w-full border p-2 rounded" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">Valor (R$)</label>
                    <input type="number" step="0.01" name="amount" value="<?php echo e($transaction->amount); ?>" class="w-full border p-2 rounded" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">CPF</label>
                    <input type="text" name="cpf" value="<?php echo e($transaction->cpf); ?>" class="w-full border p-2 rounded" required>
                </div>
                <div>
                    <label class="block text-sm font-medium">Tipo</label>
                    <select name="type" class="w-full border p-2 rounded">
                        <option value="income" <?php echo e($transaction->type == 'income' ? 'selected' : ''); ?>>Entrada</option>
                        <option value="expense" <?php echo e($transaction->type == 'expense' ? 'selected' : ''); ?>>Saída</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Status</label>
                    <select name="status" class="w-full border p-2 rounded">
                        <option value="processing" <?php echo e($transaction->status == 'processing' ? 'selected' : ''); ?>>Em Processamento</option>
                        <option value="approved" <?php echo e($transaction->status == 'approved' ? 'selected' : ''); ?>>Aprovada</option>
                        <option value="denied" <?php echo e($transaction->status == 'denied' ? 'selected' : ''); ?>>Negada</option>
                    </select>
                </div>
                <button type="submit" class="bg-black text-white p-3 rounded font-bold hover:bg-gray-800">ATUALIZAR</button>
            </div>
        </form>
    </div>
</body>
</html>
<?php /**PATH C:\Projetos\Desafiophp\resources\views/transactions/edit.blade.php ENDPATH**/ ?>