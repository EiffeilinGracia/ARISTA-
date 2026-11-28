@extends('layouts.kids')

@section('content')
<div class="max-w-4xl mx-auto">
    <div id="learning-phase" class="kids-card p-6 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl">
        <div class="text-6xl animate-bounce inline-block mb-2">🧸✨</div>
        <h1 class="text-4xl font-black text-purple-600 mb-2">Kamus Pintar Mengenal Benda</h1>
        <p class="text-md font-bold text-gray-500 mb-6">Yuk kita lihat nama benda-benda hebat di sekitar kita sebelum kuis 15 detik! 🌟</p>
        
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3 p-4 bg-purple-50 rounded-2xl border-2 border-dashed border-purple-200 max-h-[350px] overflow-y-auto shadow-inner text-center font-bold text-gray-700">
            <div class="bg-white p-3 rounded-2xl shadow-sm border border-white"><div class="text-3xl mb-1">🎒</div><span class="text-sm">Tas untuk menaruh buku dan alat tulis</span></div>
            <div class="bg-white p-3 rounded-2xl shadow-sm border border-white"><div class="text-3xl mb-1">✏️</div><span class="text-sm">Pensil untuk menulis</span></div>
            <div class="bg-white p-3 rounded-2xl shadow-sm border border-white"><div class="text-3xl mb-1">🪟</div><span class="text-sm">Meja Belajar untuk alas tempat belajar </span></div>
            <div class="bg-white p-3 rounded-2xl shadow-sm border border-white"><div class="text-3xl mb-1">👟</div><span class="text-sm">Sepatu untuk melindungi kaki</span></div>
            <div class="bg-white p-3 rounded-2xl shadow-sm border border-white"><div class="text-3xl mb-1">🛏️</div><span class="text-sm">Bantal untuk alas kepala ketika tidur</span></div>
            <div class="bg-white p-3 rounded-2xl shadow-sm border border-white"><div class="text-3xl mb-1">🪞</div><span class="text-sm">Cermin untuk melihat penampilan sendiri</span></div>
            <div class="bg-white p-3 rounded-2xl shadow-sm border border-white"><div class="text-3xl mb-1">⚽</div><span class="text-sm">Bola Sepak untuk ditendang </span></div>
            <div class="bg-white p-3 rounded-2xl shadow-sm border border-white"><div class="text-3xl mb-1">🌂</div><span class="text-sm">Payung untuk berteduh dari hujan atau terik matahari</span></div>
            <div class="bg-white p-3 rounded-2xl shadow-sm border border-white"><div class="text-3xl mb-1">✂️</div><span class="text-sm">Gunting untuk menggunting</span></div>
            <div class="bg-white p-3 rounded-2xl shadow-sm border border-white"><div class="text-3xl mb-1">🍽️</div><span class="text-sm">Piring untuk menaruh makanan</span></div>
        </div>
        <button onclick="switchPhaseToGame()" class="btn-kids-violet mt-8 text-xl font-black px-12 py-4 bg-purple-500">Mulai Game Benda! 🚀</button>
    </div>

    <div id="game-phase" class="kids-card p-6 text-center bg-white/90 rounded-[3rem] border-4 border-white shadow-2xl hidden relative">
        <div class="flex justify-between items-center mb-6 bg-purple-100 px-6 py-3 rounded-2xl border-2 border-purple-200 text-purple-700 font-black text-xl shadow-sm">
            <div>Skor: <span id="score-val">0</span> ⭐</div>
            <div id="timer-box" class="bg-rose-500 text-white px-4 py-1.5 rounded-full border-2 border-white shadow-md text-md flex items-center gap-1.5 transition-all duration-300">⏱️ <span id="timer-val">15</span> d</div>
            <div class="text-gray-600">Soal: <span id="question-idx">1</span>/10</div>
        </div>
        <h2 id="question-text" class="text-2xl font-black text-gray-700 mb-8">Benda apakah yang dimaksud...</h2>
        <div class="grid grid-cols-2 gap-4" id="choices-container"></div>
        <div id="game-feedback" class="h-16 text-2xl font-black text-center mt-4 flex justify-center items-center"></div>
    </div>
</div>

<div id="back-arrow-menu" class="hidden fixed bottom-6 right-6 z-50 animate-bounce">
    <a href="{{ route('dashboard') }}" class="flex items-center justify-center w-16 h-16 bg-gradient-to-r from-violet-500 to-indigo-500 border-4 border-white text-white rounded-full shadow-2xl"><span class="text-3xl font-bold">➡️</span></a>
</div>
@endsection

@push('scripts')
<script>
    const objectPool = [
        { q: 'Benda apa yang kita pakai di punggung untuk membawa buku ke sekolah? 🎒', a: 'Tas', options: ['Tas', 'Sepatu', 'Bantal', 'Payung'] },
        { q: 'Benda runcing berwarna hitam yang digunakan adik untuk menulis atau menggambar? ✏️', a: 'Pensil', options: ['Pensil', 'Gunting', 'Cermin', 'Meja Belajar'] },
        { q: 'Benda berkaki empat yang permukaannya datar tempat menaruh buku saat belajar? 🪟', a: 'Meja Belajar', options: ['Meja Belajar', 'Tas', 'Piring', 'Sabun Mandi'] },
        { q: 'Benda yang wajib kita pakai di kaki pelindung sebelum berangkat sekolah? 👟', a: 'Sepatu', options: ['Sepatu', 'Bantal', 'Jam Dinding', 'Krayon Warna'] },
        { q: 'Benda empuk di kasur tempat kita meletakkan kepala saat tidur malam? 🛏️', a: 'Bantal', options: ['Bantal', 'Meja Belajar', 'Lampu Belajar', 'Piring Makan'] },
        { q: 'Benda dari kaca bening yang bisa memantulkan bayangan wajah kita? 🪞', a: 'Cermin', options: ['Cermin', 'Buku Gambar', 'Tas', 'Pensil'] },
        { q: 'Benda bulat yang kita tendang bersama teman-teman di lapangan sepak bola? ⚽', a: 'Bola Sepak', options: ['Bola Sepak', 'Jam Dinding', 'Sepatu', 'Gunting'] },
        { q: 'Benda yang kita buka di atas kepala agar terlindung dari siraman hujan air? 🌂', a: 'Payung', options: ['Payung Teduh', 'Buku Gambar', 'Lampu Belajar', 'Sabun Mandi'] },
        { q: 'Benda tajam berlubang dua yang digunakan untuk memotong kertas kerajinan? ✂️', a: 'Gunting', options: ['Gunting', 'Pensil', 'Cermin', 'Meja Belajar'] },
        { q: 'Wadah berbentuk bulat tempat menaruh nasi dan lauk saat makan siang? 🍽️', a: 'Piring', options: ['Piring', 'Tas', 'Bantal', 'Sepatu'] }
    ];
    let currentRound = 1, score = 0, wrongAttempts = 0, currentTarget = null, lockBoard = false;
    let timerInterval = null, timeLeft = 15, shuffledObjects = [];

    function switchPhaseToGame() {
        try { if (typeof playSound === 'function') playSound('snd-pop'); } catch(e){}
        document.getElementById('learning-phase').classList.add('hidden');
        document.getElementById('game-phase').classList.remove('hidden');
        shuffledObjects = [...objectPool].sort(() => 0.5 - Math.random());
        initRound();
    }

    function initRound() {
        if(currentRound > 10) { endGame(); return; }
        lockBoard = false; wrongAttempts = 0;
        document.getElementById('question-idx').innerText = currentRound;
        document.getElementById('game-feedback').innerText = '';

        clearInterval(timerInterval); timeLeft = 15;
        const timerBox = document.getElementById('timer-box'); const timerVal = document.getElementById('timer-val');
        timerVal.innerText = timeLeft;
        timerBox.className = "bg-rose-500 text-white px-4 py-1.5 rounded-full border-2 border-white shadow-md text-md flex items-center gap-1.5 transition-all duration-300";

        timerInterval = setInterval(() => {
            timeLeft--; timerVal.innerText = timeLeft;
            if(timeLeft <= 5) { timerBox.classList.toggle('bg-red-600'); timerBox.classList.toggle('scale-105'); }
            if(timeLeft <= 0) { handleTimeOut(); }
        }, 1000);

        currentTarget = shuffledObjects[currentRound - 1];
        document.getElementById('question-text').innerText = currentTarget.q;

        const container = document.getElementById('choices-container'); container.innerHTML = '';
        let currentOptions = [...currentTarget.options].sort(() => 0.5 - Math.random());
        currentOptions.forEach(val => {
            const btn = document.createElement('button');
            btn.className = "w-full btn-kids-blue font-black py-4 rounded-xl text-lg bg-white text-gray-700 border border-purple-200 shadow-sm object-choice-btn transition-all";
            btn.innerText = val;
            btn.addEventListener('click', () => checkAnswer(val, btn));
            container.appendChild(btn);
        });
    }

    function handleTimeOut() {
        if(lockBoard) return; lockBoard = true; clearInterval(timerInterval);
        try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e){}
        document.getElementById('game-feedback').innerHTML = `<span class="text-red-500 font-bold animate-pulse">⏰ Waktu Habis! Jawabannya: <b>${currentTarget.a}</b></span>`;
        document.querySelectorAll('.object-choice-btn').forEach(btn => {
            if(btn.innerText === currentTarget.a) btn.classList.add('bg-green-200', 'border-green-500');
        });
        setTimeout(() => { currentRound++; initRound(); }, 2500);
    }

    function checkAnswer(val, element) {
        if(lockBoard) return;
        const feedbackEl = document.getElementById('game-feedback');

        if(val === currentTarget.a) {
            lockBoard = true; clearInterval(timerInterval);
            try { if (typeof playSound === 'function') playSound('snd-correct'); } catch(e){}
            feedbackEl.innerHTML = '<span class="text-green-500 animate-bounce font-black">🎉 HEBAT! BENAR! ⭐</span>';
            score += 10; document.getElementById('score-val').innerText = score;
            setTimeout(() => { currentRound++; initRound(); }, 1500);
        } else {
            wrongAttempts++; element.classList.add('opacity-30', 'pointer-events-none');
            try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e){}
            if(wrongAttempts >= 2) {
                lockBoard = true; clearInterval(timerInterval);
                feedbackEl.innerHTML = `<span class="text-red-500 font-bold">🤔 Jawaban benar: <b class="text-2xl text-purple-600">${currentTarget.a}</b></span>`;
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
            body: JSON.stringify({ game_type: 'objects', points: score })
        }).then(() => {
            Swal.fire({ title: '🎉 Selesai!', text: 'Mengenal Benda Selesai!', icon: 'success' });
        });
    }
</script>
@endpush