<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Arista - Dunia Belajar Anak Pintar 🌟</title>
    <script src="[https://cdn.jsdelivr.net/npm/sweetalert2@11](https://cdn.jsdelivr.net/npm/sweetalert2@11)"></script>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        body {
            background: linear-gradient(135deg, #E0F7FA 0%, #E1BEE7 100%);
            font-family: 'Comic Sans MS', 'Chalkboard SE', 'Fredoka One', sans-serif;
            min-height: 100vh;
            user-select: none;
        }
        .kids-card {
            background: rgba(255, 255, 255, 0.85);
            border: 6px solid #FFFFFF;
            border-radius: 2rem;
            box-shadow: 0 15px 30px rgba(126, 87, 194, 0.15);
        }
        .btn-kids-violet {
            background-color: #9575CD;
            color: white;
            border: 4px solid #7E57C2;
            border-radius: 1.5rem;
            box-shadow: 0 8px 0 #5E35B1;
            transition: all 0.1s ease;
        }
        .btn-kids-violet:active {
            transform: translateY(6px);
            box-shadow: 0 2px 0 #5E35B1;
        }
        .btn-kids-blue {
            background-color: #4FC3F7;
            color: white;
            border: 4px solid #29B6F6;
            border-radius: 1.5rem;
            box-shadow: 0 8px 0 #0288D1;
            transition: all 0.1s ease;
        }
        .btn-kids-blue:active {
            transform: translateY(6px);
            box-shadow: 0 2px 0 #0288D1;
        }
        .pop-hover {
            transition: transform 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .pop-hover:hover {
            transform: scale(1.08) rotate(1deg);
        }
    </style>
</head>
<body class="p-4 md:p-8">
    <nav class="max-w-6xl mx-auto flex flex-wrap justify-between items-center mb-8 bg-white/70 p-4 rounded-3xl border-4 border-white shadow-md">
        <div class="flex items-center gap-3">
            <span class="text-4xl animate-bounce">✨</span>
            <a href="<?php echo e(route('dashboard')); ?>" class="text-3xl font-black text-violet-700 tracking-wider hover:opacity-80">ARISTA</a>
        </div>
        <div class="flex items-center gap-4 mt-2 sm:mt-0">
            <a href="<?php echo e(route('dashboard')); ?>" class="btn-kids-blue px-5 py-2 font-bold text-lg">🏠 Menu</a>
            <a href="<?php echo e(route('scoreboard', [])); ?>" class="btn-kids-violet px-5 py-2 font-bold text-lg">🏆 Juara</a>
            <a href="<?php echo e(route('evaluation', [])); ?>" class="btn-kids-blue px-5 py-2 font-bold text-lg">📝 Rapor</a>
            <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                <?php echo csrf_field(); ?>
                <button type="submit" class="bg-red-400 hover:bg-red-500 text-white font-bold px-4 py-2 rounded-xl text-sm border-2 border-white shadow-sm">Keluar</button>
            </form>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

<audio id="snd-correct" src="<?php echo e(asset('audio/correct.mp3')); ?>" preload="auto"></audio>
<audio id="snd-wrong" src="<?php echo e(asset('audio/wrong.mp3')); ?>" preload="auto"></audio>
<audio id="snd-pop" src="<?php echo e(asset('audio/pop.mp3')); ?>" preload="auto"></audio>
<audio id="snd-win" src="<?php echo e(asset('audio/win.mp3')); ?>" preload="auto"></audio>

    <!-- Pastikan baris script ini ada di layouts/kids.blade.php Anda -->
    <script>
        function playSound(id) {
            const el = document.getElementById(id);
            if(el) {
                el.currentTime = 0;
                el.play().catch(e => console.log("Audio play deferred"));
            }
        }
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH D:\SEM 4\Pemrograman Aplikasi Bisnis Tugas\IFDSR_PAB_EIFFEILIN GRACIA MARIO LIE-SISTEM EDUKASI INTERAKTIF ANAK USIA DINI ARISTA BERBASIS LARAVEL\resources\views/layouts/kids.blade.php ENDPATH**/ ?>