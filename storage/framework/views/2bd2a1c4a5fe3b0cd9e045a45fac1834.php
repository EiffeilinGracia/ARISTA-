<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto pb-12 px-4">
    <div class="text-center my-8">
        <h1 class="text-4xl md:text-5xl font-black text-violet-800 mb-2">Taman Bermain Arista 🌟</h1>
        <p class="text-lg text-cyan-800 font-bold mb-8">Pilih petualangan serumu hari ini!</p>
        </div>
    </div>

    <div class="space-y-10">
        
        <div>
            <h2 class="text-2xl font-black text-violet-700 mb-6 flex items-center gap-2">🔤 Dunia Bahasa & Membaca</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-6">
                <?php
                    $bahasaGames = [
                        ['🎨', 'Warna 3 Bahasa', 'game.colors', '#9575CD'],
                        ['🔤', 'Alfabet Huruf', 'game.alphabet', '#4FC3F7'],
                        ['🧩', 'Merangkai Kata', 'game.word-puzzle', '#FFB74D'],
                        ['📝', 'Kalimat Rumpang', 'game.sentence-blank', '#AED581'],
                        ['🔀', 'Susun Kalimat', 'game.unjumble-sentence', '#F48FB1']
                    ];
                ?>
                <?php $__currentLoopData = $bahasaGames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $game): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white/90 border-4 border-white rounded-3xl p-5 text-center shadow-lg hover:shadow-xl transform hover:-translate-y-2 transition-all flex flex-col items-center">
                        <div class="text-5xl mb-2"><?php echo e($game[0]); ?></div>
                        <h3 class="text-md font-black text-gray-800 mb-4"><?php echo e($game[1]); ?></h3>
                        <a href="<?php echo e(route($game[2])); ?>" class="w-full text-white font-bold py-2 rounded-xl text-sm shadow-md text-center block" style="background-color: <?php echo e($game[3]); ?>;">Main Yuk! ✨</a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div>
            <h2 class="text-2xl font-black text-cyan-700 mb-6 flex items-center gap-2">🧮 Berhitung & Logika Angka</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                <?php
                    $angkaGames = [
                        ['🍎', 'Hitung Buah Ceria', 'game.math', '#4FC3F7'],
                        ['🔢', 'Isi Angka Rumpang', 'game.missing-numbers', '#FFA726'],
                        ['中文', 'Berhitung Mandarin', 'game.mandarin-count', '#E57373'],
                        ['📐', 'Mencari Bentuk yang Sama', 'game.shapes', '#4DB6AC']
                    ];
                ?>
                <?php $__currentLoopData = $angkaGames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $game): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white/90 border-4 border-white rounded-3xl p-5 text-center shadow-lg hover:shadow-xl transform hover:-translate-y-2 transition-all flex flex-col items-center">
                        <div class="text-5xl mb-2"><?php echo e($game[0]); ?></div>
                        <h3 class="text-md font-black text-gray-800 mb-4"><?php echo e($game[1]); ?></h3>
                        <a href="<?php echo e(route($game[2])); ?>" class="w-full text-white font-bold py-2 rounded-xl text-sm shadow-md text-center block" style="background-color: <?php echo e($game[3]); ?>;">Main Yuk! ✨</a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div>
            <h2 class="text-2xl font-black text-emerald-700 mb-6 flex items-center gap-2">🌍 Pengetahuan & Iman</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                <?php
                    $imanGames = [
                        ['🧸', 'Mengenal Benda', 'game.objects', '#BA68C8'],
                        ['🫀', 'Anggota Tubuh', 'game.body-parts', '#FF8A65'],
                        ['🌤️', 'Mengenal Cuaca', 'game.weather', '#90A4AE'],
                        ['⛪', 'Belajar Alkitab', 'game.bible', '#D4AF37']
                    ];
                ?>
                <?php $__currentLoopData = $imanGames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $game): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white/90 border-4 border-white rounded-3xl p-5 text-center shadow-lg hover:shadow-xl transform hover:-translate-y-2 transition-all flex flex-col items-center">
                        <div class="text-5xl mb-2"><?php echo e($game[0]); ?></div>
                        <h3 class="text-md font-black text-gray-700 mb-4"><?php echo e($game[1]); ?></h3>
                        <a href="<?php echo e(route($game[2])); ?>" class="w-full text-white font-bold py-2 rounded-xl text-sm shadow-md text-center block" style="background-color: <?php echo e($game[3]); ?>;">Main Yuk! ✨</a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.kids', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEM 4\Pemrograman Aplikasi Bisnis Tugas\IFDSR_PAB_EIFFEILIN GRACIA MARIO LIE-SISTEM EDUKASI INTERAKTIF ANAK USIA DINI ARISTA BERBASIS LARAVEL\resources\views/dashboard.blade.php ENDPATH**/ ?>