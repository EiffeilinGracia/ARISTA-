<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arista - Masuk Ke Dunia Belajar 🌟</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        body {
            /* Latar belakang gradasi Baby Blue ke Violet Pastel */
            background: linear-gradient(135deg, #E0F7FA 0%, #E1BEE7 100%);
            font-family: 'Comic Sans MS', 'Chalkboard SE', 'Fredoka One', sans-serif;
            user-select: none;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="bg-white/90 border-8 border-white rounded-[2.5rem] shadow-2xl p-8 max-w-md w-full text-center transform hover:scale-[1.02] transition-transform duration-300">
        <div class="text-6xl mb-2 animate-bounce">✨🎨✨</div>
        <h1 class="text-4xl font-black text-violet-700 tracking-wider mb-1 drop-shadow-sm">ARISTA</h1>
        <p class="text-cyan-700 font-bold mb-6">Ayo masuk untuk bermain dan belajar! 🚀</p>

        <?php if($errors->any()): ?>
            <div class="mb-4 bg-red-100 border-2 border-red-300 text-red-600 font-bold p-3 rounded-xl text-sm">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>🤔 Ops! Periksa email atau sandi kembali ya.</li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-4 text-left">
            <?php echo csrf_field(); ?>

            <div>
                <label class="block text-gray-700 font-black mb-1 ml-1">📧 Email Orang Tua / Guru:</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus class="w-full px-4 py-3 rounded-2xl border-4 border-violet-200 focus:border-violet-400 focus:outline-none font-bold text-gray-700 shadow-inner">
            </div>

            <div>
                <label class="block text-gray-700 font-black mb-1 ml-1">🔑 Kata Sandi (Password):</label>
                <input type="password" name="password" required class="w-full px-4 py-3 rounded-2xl border-4 border-violet-200 focus:border-violet-400 focus:outline-none font-bold text-gray-700 shadow-inner">
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="flex items-center font-bold text-gray-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="w-5 h-5 rounded border-gray-300 text-violet-600 focus:ring-violet-400 mr-2">
                    Ingat Saya 🤔
                </label>
            </div>

            <button type="submit" class="w-full bg-[#9575CD] hover:bg-[#7E57C2] text-white font-black text-xl py-4 rounded-2xl border-b-8 border-[#5E35B1] active:border-b-2 active:translate-y-1 transition-all shadow-md text-center block">
                Masuk Sekarang! ⭐
            </button>
        </form>

        <div class="mt-6 pt-4 border-t-4 border-dashed border-violet-100">
            <p class="text-gray-500 font-bold">Belum punya akun anak pintar?</p>
            <a href="<?php echo e(route('register')); ?>" class="inline-block mt-2 text-cyan-600 hover:text-cyan-800 font-black text-xl underline tracking-wide animate-pulse">
                Daftar Akun Baru Di Sini! 🎒
            </a>
        </div>
    </div>
</body>
</html><?php /**PATH D:\SEM 4\Pemrograman Aplikasi Bisnis Tugas\IFDSR_PAB_EIFFEILIN GRACIA MARIO LIE-SISTEM EDUKASI INTERAKTIF ANAK USIA DINI ARISTA BERBASIS LARAVEL\resources\views/auth/login.blade.php ENDPATH**/ ?>