<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Transação - Desafiophp</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-2xl w-full bg-white p-8 rounded-lg shadow-lg border border-gray-200">
        
        <div class="flex justify-between items-center mb-8 border-b pb-4">
            <h1 class="text-2xl font-bold text-gray-800">Nova Transação</h1>
            <a href="/" class="text-gray-500 hover:text-black text-sm font-medium transition flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Voltar para a lista
            </a>
        </div>

        <!-- FORMULÁRIO COM MÉTODO POST EXPLÍCITO -->
        <form action="/transactions" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Descrição</label>
                    <input type="text" name="description" class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-black outline-none" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Valor (R$ )</label>
                    <input type="number" step="0.01" name="amount" class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-black outline-none" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">CPF</label>
                    <input type="text" name="cpf" class="w-full border border-gray-300 rounded-md p-3 focus:ring-2 focus:ring-black outline-none" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tipo</label>
                    <select name="type" class="w-full border border-gray-300 rounded-md p-3 bg-white focus:ring-2 focus:ring-black outline-none">
                        <option value="income">Entrada</option>
                        <option value="expense">Saída</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-md p-3 bg-white focus:ring-2 focus:ring-black outline-none">
                        <option value="processing">Em Processamento</option>
                        <option value="approved">Aprovada</option>
                        <option value="denied">Negada</option>
                    </select>
                </div>

                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Documento</label>
                    <input type="file" name="document" class="w-full border border-gray-300 rounded-md p-2 text-sm text-gray-500">
                </div>
            </div>

            <div class="mt-8">
                <button type="submit" class="w-full bg-black text-white p-4 rounded-md font-bold text-lg hover:bg-gray-800 shadow-md transition uppercase tracking-widest">
                    <i class="fas fa-save mr-2"></i> SALVAR TRANSAÇÃO
                </button>
            </div>
        </form>
    </div>
</body>
</html>

<?php /**PATH C:\Projetos\Desafiophp\resources\views/transactions/create.blade.php ENDPATH**/ ?>