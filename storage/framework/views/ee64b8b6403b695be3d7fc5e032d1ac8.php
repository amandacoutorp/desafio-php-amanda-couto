<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Desafio PHP</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-96">
        <h1 class="text-2xl font-bold mb-6 text-center">Login</h1>
        
        <form action="/login" method="POST">
            <?php echo csrf_field(); ?>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">E-mail</label>
                <input type="email" name="email" class="mt-1 block w-full border border-gray-300 rounded-md p-2" required>
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700">Senha</label>
                <input type="password" name="password" class="mt-1 block w-full border border-gray-300 rounded-md p-2" required>
            </div>
            
            <?php if($errors->any( )): ?>
                <p class="text-red-500 text-sm mb-4"><?php echo e($errors->first()); ?></p>
            <?php endif; ?>

            <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded-md hover:bg-blue-700">Entrar</button>
        </form>
    </div>
</body>
</html>
<?php /**PATH C:\Projetos\Desafiophp\resources\views/auth/login.blade.php ENDPATH**/ ?>