

<?php $__env->startSection('content'); ?>
<div class="max-w-5xl mx-auto">
    <div id="learning-phase" class="kids-card p-6 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl">
        <div class="text-6xl animate-bounce inline-block mb-2">🎨📢</div>
        <h1 class="text-4xl font-black text-violet-700 mb-2">Kamus Warna 3 Bahasa</h1>
        <p class="text-md font-bold text-gray-500 mb-6">Klik bulatan warna di bawah ini untuk mendengarkan suaranya dalam 3 bahasa! 🔊</p>

        <div id="learning-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-5 p-5 bg-violet-50 rounded-2xl border-2 border-dashed border-violet-200 max-h-[450px] overflow-y-auto text-center font-bold text-gray-700 shadow-inner">
            </div>

        <button onclick="switchPhaseToGame()" class="btn-kids-violet mt-8 text-xl font-black px-12 py-4 bg-purple-500 shadow-purple-600 animate-pulse">Siap, Mulai Tantangan Kuis! 🚀</button>
    </div>

    <div id="game-phase" class="kids-card p-6 md:p-10 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl hidden relative">
        <div class="flex justify-between items-center mb-6 bg-purple-100 px-6 py-3 rounded-2xl border-2 border-purple-200 font-black text-xl shadow-sm">
            <div class="text-purple-700">Skor: <span id="score-val">0</span> ⭐️</div>
            <div id="timer-box" class="bg-rose-500 text-white px-4 py-1.5 rounded-full border-2 border-white shadow-md text-md flex items-center gap-1.5 transition-all duration-300">
                ⏱️ <span id="timer-val">15</span> Detik
            </div>
            <div class="text-teal-600">Soal: <span id="question-idx">1</span>/10</div>
        </div>

        <h2 class="text-2xl font-black text-gray-700 my-4 tracking-wide">Pilih lingkaran warna yang tepat untuk petunjuk ini:</h2>
        
        <div class="bg-gradient-to-br from-amber-50 to-orange-50 p-6 rounded-[2.5rem] border-4 border-dashed border-purple-300 my-6 shadow-inner max-w-xl mx-auto cursor-pointer pop-hover" onclick="replayAudio()" title="Klik untuk mengulang suara!">
            <div id="target-main">
                <div id="target-id" class="text-xl text-gray-500 font-bold mb-1">...</div>
                <div id="target-en" class="text-4xl font-black text-gray-800 tracking-wider">...</div>
            </div>
            <div id="target-sub" class="text-2xl font-bold text-purple-600 mt-2">...</div>
            <div class="text-xs text-gray-400 mt-3 flex items-center justify-center gap-1">🔊 <span class="italic">Klik papan untuk mengulang suara</span></div>
        </div>

        <div class="flex flex-wrap justify-center gap-6 my-8" id="options-container"></div>
        <div id="game-feedback" class="h-16 text-2xl font-black text-center mt-4 flex justify-center items-center"></div>
    </div>
</div>

<div id="back-arrow-menu" class="hidden fixed bottom-6 right-6 z-50 animate-bounce">
    <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center justify-center w-16 h-16 bg-gradient-to-r from-violet-500 to-indigo-500 border-4 border-white text-white rounded-full shadow-2xl hover:scale-110 transform transition-all">
        <span class="text-3xl font-bold">➡️</span>
    </a>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const colorPool = [
        { id: 'red', name_id: 'Merah', name_en: 'Red', name_zh: '红 (Hóng)', speak_zh: '红', hex: '#EF4444' },
        { id: 'blue', name_id: 'Biru', name_en: 'Blue', name_zh: '蓝 (Lán)', speak_zh: '蓝', hex: '#3B82F6' },
        { id: 'yellow', name_id: 'Kuning', name_en: 'Yellow', name_zh: '黄 (Huáng)', speak_zh: '黄', hex: '#FACC15' },
        { id: 'green', name_id: 'Hijau', name_en: 'Green', name_zh: '绿 (Lǜ)', speak_zh: '绿', hex: '#22C55E' },
        { id: 'purple', name_id: 'Ungu', name_en: 'Purple', name_zh: '紫 (Zǐ)', speak_zh: '紫', hex: '#A855F7' },
        { id: 'merah muda', name_id: 'Merah muda', name_en: 'Pink', name_zh: '粉红 (Fěnhóng)', speak_zh: '粉红', hex: '#F472B6' },
        { id: 'orange', name_id: 'Oranye', name_en: 'Orange', name_zh: '橙 (Chéng)', speak_zh: '橙', hex: '#F97316' },
        { id: 'brown', name_id: 'Cokelat', name_en: 'Brown', name_zh: '褐 (Hè)', speak_zh: '褐', hex: '#78350F' },
        { id: 'black', name_id: 'Hitam', name_en: 'Black', name_zh: '黑 (Hēi)', speak_zh: '黑', hex: '#1F2937' },
        { id: 'white', name_id: 'Putih', name_en: 'White', name_zh: '白 (Bái)', speak_zh: '白', hex: '#FFFFFF' },
        { id: 'grey', name_id: 'Abu-abu', name_en: 'Grey', name_zh: '灰 (Huī)', speak_zh: '灰', hex: '#94A3B8' },
        { id: 'gold', name_id: 'Emas', name_en: 'Gold', name_zh: '金 (Jīn)', speak_zh: '金', hex: '#D4AF37' }
    ];

    let currentRound = 1, score = 0, wrongAttempts = 0, currentTarget = null, lockBoard = false;
    let timerInterval = null, timeLeft = 15, shuffledColors = [];

    function speakColor(idText, enText, zhText) {
        try {
            window.speechSynthesis.cancel(); 
            
            let msgId = new SpeechSynthesisUtterance(idText);
            msgId.lang = 'id-ID'; 
            msgId.rate = 0.9;
            window.speechSynthesis.speak(msgId);

            let msgEn = new SpeechSynthesisUtterance(enText);
            msgEn.lang = 'en-US';
            msgEn.rate = 0.9;
            window.speechSynthesis.speak(msgEn);

            let msgZh = new SpeechSynthesisUtterance(zhText);
            msgZh.lang = 'zh-CN';
            msgZh.rate = 0.8;
            window.speechSynthesis.speak(msgZh);
            
            if (typeof playSound === 'function') playSound('snd-pop');
        } catch(e) {
            console.log("Browser tidak mendukung TTS");
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const grid = document.getElementById('learning-grid');
        colorPool.forEach(c => {
            const extraBorder = c.id === 'white' ? 'border-gray-300' : 'border-white';
            grid.innerHTML += `
                <div onclick="speakColor('${c.name_id}', '${c.name_en}', '${c.speak_zh}')" class="bg-white p-4 rounded-[2rem] border-b-8 border-gray-200 shadow-lg cursor-pointer hover:scale-105 hover:border-violet-400 transition-all active:translate-y-2 active:border-b-0 flex flex-col items-center justify-between">
                    <div class="w-20 h-20 rounded-full border-4 ${extraBorder} shadow-xl mb-3 flex-shrink-0 transition-transform transform hover:rotate-6" style="background-color: ${c.hex}; box-shadow: 0 10px 20px rgba(0,0,0,0.15), inset 0 4px 0px rgba(255,255,255,0.35);"></div>
                    <div class="w-full">
                        <div class="text-xs text-gray-400 font-bold">ID: ${c.name_id}</div>
                        <div class="text-sm text-gray-800 font-black">EN: ${c.name_en}</div>
                        <div class="text-md text-purple-600 font-black mt-1 bg-purple-50 rounded-lg py-0.5">${c.name_zh}</div>
                    </div>
                </div>
            `;
        });
    });

    function switchPhaseToGame() {
        try { if (typeof playSound === 'function') playSound('snd-pop'); } catch(e) {}
        window.speechSynthesis.cancel(); 
        document.getElementById('learning-phase').classList.add('hidden');
        document.getElementById('game-phase').classList.remove('hidden');
        shuffledColors = [...colorPool].sort(() => 0.5 - Math.random());
        initRound();
    }

    function initRound() {
        if(currentRound > 10) { endGame(); return; }
        lockBoard = false; wrongAttempts = 0;
        document.getElementById('question-idx').innerText = currentRound;
        document.getElementById('game-feedback').innerText = '';

        clearInterval(timerInterval);
        timeLeft = 15;
        const timerBox = document.getElementById('timer-box');
        const timerVal = document.getElementById('timer-val');
        timerVal.innerText = timeLeft;
        timerBox.className = "bg-rose-500 text-white px-4 py-1.5 rounded-full border-2 border-white shadow-md text-md flex items-center gap-1.5 transition-all duration-300";

        timerInterval = setInterval(() => {
            timeLeft--;
            timerVal.innerText = timeLeft;
            if(timeLeft <= 5) {
                timerBox.classList.toggle('bg-red-600');
                timerBox.classList.toggle('scale-105');
            }
            if(timeLeft <= 0) { handleTimeOut(); }
        }, 1000);

        currentTarget = shuffledColors[currentRound - 1];

        replayAudio();

        document.getElementById('target-id').innerText = `ID: ${currentTarget.name_id}`;
        document.getElementById('target-en').innerText = `English: ${currentTarget.name_en}`;
        document.getElementById('target-sub').innerText = `Mandarin: ${currentTarget.name_zh}`;

        let options = [currentTarget];
        while(options.length < 4) {
            let fake = colorPool[Math.floor(Math.random() * colorPool.length)];
            if(!options.find(o => o.id === fake.id)) options.push(fake);
        }
        options.sort(() => 0.5 - Math.random());

        const container = document.getElementById('options-container'); container.innerHTML = '';
        options.forEach(color => {
            const ball = document.createElement('div');
            ball.className = "w-24 h-24 rounded-full border-4 border-white shadow-xl pop-hover cursor-pointer option-ball flex-shrink-0 transition-all";
            ball.style.backgroundColor = color.hex;
            if(color.id === 'white') ball.style.borderColor = '#D1D5DB';
            ball.dataset.colorId = color.id;
            ball.addEventListener('click', function() { checkAnswer(this.dataset.colorId, ball); });
            container.appendChild(ball);
        });
    }

    function replayAudio() {
        if(!currentTarget || lockBoard) return;
        speakColor(currentTarget.name_id, currentTarget.name_en, currentTarget.speak_zh);
    }

    function handleTimeOut() {
        if(lockBoard) return;
        lockBoard = true;
        clearInterval(timerInterval);
        try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e) {}
        
        const feedbackEl = document.getElementById('game-feedback');
        feedbackEl.innerHTML = `<span class="text-red-500 font-black animate-pulse">⏰ Waktu Habis! Jawabannya: <b class="text-2xl text-purple-600">${currentTarget.name_id}</b></span>`;
        
        document.querySelectorAll('.option-ball').forEach(ball => {
            if(ball.dataset.colorId === currentTarget.id) ball.classList.add('animate-pulse', 'border-green-500', 'scale-110');
            else ball.style.opacity = '0.2';
        });

        setTimeout(() => { currentRound++; initRound(); }, 2500);
    }

    function checkAnswer(selectedId, element) {
        if(lockBoard) return;
        const feedbackEl = document.getElementById('game-feedback');

        if(selectedId === currentTarget.id) {
            lockBoard = true;
            clearInterval(timerInterval);
            window.speechSynthesis.cancel();
            
            try { if (typeof playSound === 'function') playSound('snd-correct'); } catch(e) {}
            feedbackEl.innerHTML = '<span class="text-green-500 font-black animate-bounce">🎉 EXCELLENT! BENAR! ⭐</span>';
            score += 10;
            document.getElementById('score-val').innerText = score;
            setTimeout(() => { currentRound++; initRound(); }, 1500);
        } else {
            wrongAttempts++;
            element.style.opacity = '0.2';
            element.style.pointerEvents = 'none';
            try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e) {}

            if(wrongAttempts >= 2) {
                lockBoard = true;
                clearInterval(timerInterval);
                window.speechSynthesis.cancel();
                feedbackEl.innerHTML = `<span class="text-red-500 font-bold">🤔 Kesempatan Habis! Targetnya: <b class="text-2xl text-purple-600">${currentTarget.name_id}</b></span>`;
                
                document.querySelectorAll('.option-ball').forEach(ball => {
                    if(ball.dataset.colorId === currentTarget.id) ball.classList.add('border-green-500');
                });
                setTimeout(() => { currentRound++; initRound(); }, 2500);
            } else {
                feedbackEl.innerHTML = '<span class="text-red-500 font-black">❌ Salah, Coba 1 kali lagi!</span>';
            }
        }
    }

    function endGame() {
        clearInterval(timerInterval);
        window.speechSynthesis.cancel();
        try { if (typeof playSound === 'function') playSound('snd-win'); } catch(e) {}
        document.getElementById('back-arrow-menu').classList.remove('hidden');
        
        fetch("<?php echo e(route('game.save-score')); ?>", {
            method: "POST",
            headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
            body: JSON.stringify({ game_type: 'colors', points: score })
        }).then(() => {
            Swal.fire({
                title: '🎉 Luar Biasa Hebat! 🎉',
                text: `Kamu menyelesaikan Kuis Warna dengan nilai ${score} Bintang!`,
                icon: 'success',
                confirmButtonColor: '#8B5CF6'
            });
        });
    }
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.kids', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\SEM 4\Pemrograman Aplikasi Bisnis Tugas\IFDSR_PAB_EIFFEILIN GRACIA MARIO LIE-SISTEM EDUKASI INTERAKTIF ANAK USIA DINI ARISTA BERBASIS LARAVEL\resources\views/games/colors.blade.php ENDPATH**/ ?>