@extends('layouts.kids')

@section('content')
<div class="max-w-4xl mx-auto">
    <div id="learning-phase" class="kids-card p-6 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl">
        <h1 class="text-4xl font-black text-teal-600 mb-2">📐 Mengenal Macam-Macam Bentuk</h1>
        <p class="text-md font-bold text-gray-500 mb-8">Yuk perhatikan bentuk geometris indah di bawah ini sebelum tantangan waktu 15 detik dimulai! ⭐️</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4 bg-teal-50 rounded-2xl border-2 border-dashed border-teal-300 font-bold text-gray-700">
            <div class="bg-white p-3 rounded-xl shadow-sm"><span class="text-3xl text-red-400">🔴</span><br>Lingkaran</div>
            <div class="bg-white p-3 rounded-xl shadow-sm"><span class="text-3xl text-blue-400">🟦</span><br>Kotak</div>
            <div class="bg-white p-3 rounded-xl shadow-sm"><span class="text-3xl text-purple-400">⭐</span><br>Bintang</div>
            <div class="bg-white p-3 rounded-xl shadow-sm"><span class="text-3xl text-pink-400">❤️</span><br>Hati</div>
            <div class="bg-white p-3 rounded-xl shadow-sm"><span class="text-3xl text-orange-400">🪁</span><br>Layang-layang</div>
            <div class="bg-white p-3 rounded-xl shadow-sm"><span class="text-3xl text-yellow-500">📐</span><br>Segitiga</div>
            <div class="bg-white p-3 rounded-xl shadow-sm"><span class="text-3xl text-emerald-400">🥚</span><br>Lonjong (Oval)</div>
            <div class="bg-white p-3 rounded-xl shadow-sm"><span class="text-3xl text-amber-600">💵</span><br>Persegi Panjang</div>
        </div>
        <button onclick="switchPhaseToGame()" class="btn-kids-blue mt-8 text-xl font-black px-12 py-4 bg-teal-500 border-teal-600 shadow-teal-700">Ayo Mulai Kuis! 🚀</button>
    </div>

    <div id="game-phase" class="kids-card p-6 md:p-10 text-center bg-white/90 rounded-[3rem] border-4 border-white shadow-2xl hidden relative">
        <div class="flex justify-between items-center mb-6 bg-teal-100 px-6 py-3 rounded-2xl border-2 border-teal-300 text-teal-700 font-black text-xl shadow-sm">
            <div>Skor: <span id="score-val">0</span> ⭐</div>
            <div id="timer-box" class="bg-rose-500 text-white px-4 py-1.5 rounded-full border-2 border-white shadow-md text-md flex items-center gap-1.5 transition-all duration-300">
                ⏱️ <span id="timer-val">15</span> Detik
            </div>
            <div class="text-gray-600">Soal: <span id="question-idx">1</span>/10</div>
        </div>
        <h2 id="instruction-text" class="text-2xl font-black text-gray-700 mb-4">Cari benda berbentuk...</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 justify-items-center my-8" id="options-container"></div>
        <div id="game-feedback" class="h-16 text-2xl font-black text-center mt-4 flex justify-center items-center"></div>
    </div>
</div>

<div id="back-arrow-menu" class="hidden fixed bottom-6 right-6 z-50 animate-bounce">
    <a href="{{ route('dashboard') }}" class="flex items-center justify-center w-16 h-16 bg-gradient-to-r from-violet-500 to-indigo-500 border-4 border-white text-white rounded-full shadow-2xl">
        <span class="text-3xl font-bold">➡️</span>
    </a>
</div>
@endsection

@push('scripts')
<script>
    const shapePool = [
        { item: '⚽ Bola Sepak', a: '⚽', options: ['⚽', '📦', '🍕', '💎'] },
        { item: '📦 Kardus Hadiah', a: '📦', options: ['📦', '🔴', '📐', '🪙'] },
        { item: '🍕 Potongan Pizza', a: '🍕', options: ['🍕', '🍩', '💵', '🎈'] },
        { item: '⭐ Bintang Langit', a: '⭐', options: ['⭐', '🍎', '🪙', '📦'] },
        { item: '❤️ Balon Cinta', a: '❤️', options: ['❤️', '🟦', '🥚', '📐'] },
        { item: '🪁 Layangan Terbang', a: '🪁', options: ['🪁', '🔴', '📦', '🍩'] },
        { item: '🥚 Telur Ayam (Oval)', a: '🥚', options: ['🥚', '🟦', '⭐', '🍕'] },
        { item: '💵 Uang Kertas', a: '💵', options: ['💵', '🔴', '📐', '❤️'] },
        { item: '🍩 Donat Manis', a: '🍩', options: ['🍩', '📦', '🍕', '🪁'] },
        { item: '💎 Cincin Berlian', a: '💎', options: ['💎', '🔴', '🥚', '💵'] }
    ];
    let currentRound = 1, score = 0, wrongAttempts = 0, currentTarget = null, lockBoard = false;
    let timerInterval = null, timeLeft = 15, shuffledShapes = [];

    function switchPhaseToGame() {
        try { if (typeof playSound === 'function') playSound('snd-pop'); } catch(e){}
        document.getElementById('learning-phase').classList.add('hidden');
        document.getElementById('game-phase').classList.remove('hidden');
        shuffledShapes = [...shapePool].sort(() => 0.5 - Math.random());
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

        currentTarget = shuffledShapes[currentRound - 1];
        document.getElementById('instruction-text').innerText = `Manakah benda berbentuk sama dengan objek: ${currentTarget.item}?`;

        const container = document.getElementById('options-container'); container.innerHTML = '';
        let currentOptions = [...currentTarget.options].sort(() => 0.5 - Math.random());
        currentOptions.forEach(val => {
            const btn = document.createElement('button');
            btn.className = "w-24 h-24 text-4xl bg-white rounded-2xl border-4 border-teal-200 shadow pop-hover flex items-center justify-center shape-ball transition-all";
            btn.innerText = val;
            btn.addEventListener('click', () => checkAnswer(val, btn));
            container.appendChild(btn);
        });
    }

    function handleTimeOut() {
        if(lockBoard) return;
        lockBoard = true;
        clearInterval(timerInterval);
        try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e){}
        document.getElementById('game-feedback').innerHTML = `<span class="text-red-500 font-bold animate-pulse">⏰ Waktu Habis! Jawaban: <b class="text-3xl text-teal-600">${currentTarget.a}</b></span>`;
        document.querySelectorAll('.shape-ball').forEach(btn => {
            if(btn.innerText === currentTarget.a) btn.classList.add('border-green-500', 'animate-pulse');
        });
        setTimeout(() => { currentRound++; initRound(); }, 2500);
    }

    function checkAnswer(val, element) {
        if(lockBoard) return;
        const feedbackEl = document.getElementById('game-feedback');

        if(val === currentTarget.a) {
            lockBoard = true;
            clearInterval(timerInterval);
            try { if (typeof playSound === 'function') playSound('snd-correct'); } catch(e){}
            feedbackEl.innerHTML = '<span class="text-green-500 animate-bounce font-black">🎉 HEBAT! BENAR! ⭐</span>';
            score += 10; document.getElementById('score-val').innerText = score;
            setTimeout(() => { currentRound++; initRound(); }, 1500);
        } else {
            wrongAttempts++; element.classList.add('opacity-30', 'pointer-events-none');
            try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e){}
            if(wrongAttempts >= 2) {
                lockBoard = true;
                clearInterval(timerInterval);
                feedbackEl.innerHTML = `<span class="text-red-500 font-bold">🤔 Jawaban yang benar: <b class="text-3xl text-teal-600">${currentTarget.a}</b></span>`;
                setTimeout(() => { currentRound++; initRound(); }, 2500);
            } else { 
                feedbackEl.innerHTML = '<span class="text-red-500 font-black">❌ Salah, Coba 1 kali lagi!</span>';
            }
        }
    }

    function endGame() {
        clearInterval(timerInterval);
        try { if (typeof playSound === 'function') playSound('snd-win'); } catch(e){}
        document.getElementById('back-arrow-menu').classList.remove('hidden');
        fetch("{{ route('game.save-score') }}", {
            method: "POST",
            headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
            body: JSON.stringify({ game_type: 'shapes', points: score })
        }).then(() => {
            Swal.fire({ title: '🎉 Hebat!', text: 'Permainan Bentuk Selesai!', icon: 'success' });
        });
    }
</script>
@endpush