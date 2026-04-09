<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Desafiophp - Transações</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="flex h-screen bg-gray-100 font-sans">

    <div class="w-64 bg-gray-900 text-white flex flex-col shadow-xl">
        <div class="p-6 text-2xl font-bold border-b border-gray-800 tracking-tight">Desafiophp</div>
        <nav class="flex-1 p-4">
            <a href="/transactions" class="flex items-center py-3 px-4 rounded-lg bg-gray-800 text-white mb-2">
                <i class="fas fa-exchange-alt mr-3"></i> Transações
            </a>
        </nav>
        <div class="p-4 border-t border-gray-800">
            <form action="/logout" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full flex items-center py-2 px-4 text-gray-400 hover:text-white hover:bg-red-900/20 rounded-lg transition-colors">
                    <i class="fas fa-sign-out-alt mr-3"></i> Sair
                </button>
            </form>
        </div>
    </div>

    <div class="flex-1 flex flex-col overflow-hidden">
        
        <header class="flex justify-between items-center p-6 bg-white border-b shadow-sm">
            <h1 class="text-2xl font-bold text-gray-800">Transações</h1>
            <a href="/transactions/create" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-lg text-sm font-bold uppercase tracking-wider shadow-md">
                + Criar transação
            </a>
        </header>

        <main class="flex-1 overflow-auto p-8">
            
            <?php if(session('success')): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 shadow-sm">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Data</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Descrição</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Valor</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-500"><?php echo e($transaction->created_at->format('d/m/Y H:i')); ?></td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900"><?php echo e($transaction->description); ?></td>
                                <td class="px-6 py-4 text-sm font-bold">R$ <?php echo e(number_format($transaction->amount, 2, ',', '.')); ?></td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-3 py-1 border rounded-full text-xs font-black uppercase <?php echo e($transaction->status == 'approved' ? 'bg-green-100 text-green-700' : ($transaction->status == 'denied' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700')); ?>">
                                        <?php echo e($transaction->status); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center space-x-2">
                                        <a href="/transactions/<?php echo e($transaction->id); ?>" class="text-blue-600 hover:bg-blue-100 p-2 rounded-lg transition-colors" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <a href="/transactions/<?php echo e($transaction->id); ?>/edit" class="text-yellow-600 hover:bg-yellow-100 p-2 rounded-lg transition-colors" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="/transactions/<?php echo e($transaction->id); ?>" method="POST" onsubmit="return confirm('Deseja excluir?')">
                                            <?php echo csrf_field(); ?> 
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="text-red-600 hover:bg-red-100 p-2 rounded-lg transition-colors" title="Excluir">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>






<?php /**PATH C:\Projetos\Desafiophp\resources\views/transactions/index.blade.php ENDPATH**/ ?>