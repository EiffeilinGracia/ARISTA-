@extends('layouts.kids')

@section('content')
<div class="max-w-4xl mx-auto">
    <div id="learning-phase" class="kids-card p-6 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl">
        <div class="text-6xl animate-bounce inline-block mb-2">🧮🔢</div>
        <h1 class="text-4xl font-black text-emerald-600 mb-2">Matematika Ceria</h1>
        <p class="text-md font-bold text-gray-500 mb-6">Yuk ingat kembali simbol berhitung dan angka dasar sebelum mulai kuis! 💡</p>
        
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 p-5 bg-emerald-50 rounded-2xl border-2 border-dashed border-emerald-200 shadow-inner text-center font-bold text-gray-700">

            <div class="bg-white p-3 rounded-2xl border-b-4 border-emerald-200 hover:scale-105 transition-transform"><span class="text-4xl text-emerald-500 font-black">➕</span><br><span class="text-sm">Tambah</span><p class="text-[10px] text-gray-400 mt-1">Makin Banyak</p></div>
            <div class="bg-white p-3 rounded-2xl border-b-4 border-emerald-200 hover:scale-105 transition-transform"><span class="text-4xl text-rose-500 font-black">➖</span><br><span class="text-sm">Kurang</span><p class="text-[10px] text-gray-400 mt-1">Makin Sedikit</p></div>
            <div class="bg-white p-3 rounded-2xl border-b-4 border-emerald-200 hover:scale-105 transition-transform"><span class="text-4xl text-blue-500 font-black">🟰</span><br><span class="text-sm">Sama Dengan</span><p class="text-[10px] text-gray-400 mt-1">Hasil Akhir</p></div>

            <div class="bg-white p-3 rounded-2xl border-b-4 border-emerald-200 hover:scale-105 transition-transform"><span class="text-3xl">🍎</span><br><span class="text-sm">1 (Satu)</span></div>
            <div class="bg-white p-3 rounded-2xl border-b-4 border-emerald-200 hover:scale-105 transition-transform"><span class="text-3xl">🍎🍎</span><br><span class="text-sm">2 (Dua)</span></div>
            <div class="bg-white p-3 rounded-2xl border-b-4 border-emerald-200 hover:scale-105 transition-transform"><span class="text-2xl">🍎🍎🍎</span><br><span class="text-sm">3 (Tiga)</span></div>
            <div class="bg-white p-3 rounded-2xl border-b-4 border-emerald-200 hover:scale-105 transition-transform"><span class="text-2xl">🍎🍎<br>🍎🍎</span><br><span class="text-sm">4 (Empat)</span></div>
            <div class="bg-white p-3 rounded-2xl border-b-4 border-emerald-200 hover:scale-105 transition-transform"><span class="text-2xl">🍎🍎🍎<br>🍎🍎</span><br><span class="text-sm">5 (Lima)</span></div>
        </div>
        
        <button onclick="switchPhaseToGame()" class="btn-kids-violet mt-8 text-xl font-black px-12 py-4 bg-emerald-500 border-emerald-600 shadow-shadow animate-pulse text-white rounded-full">Aku Pintar Berhitung! 🚀</button>
    </div>

    <div id="game-phase" class="kids-card p-6 text-center bg-white/90 rounded-[3rem] border-4 border-white shadow-2xl hidden relative">
        <div class="flex justify-between items-center mb-6 bg-emerald-100 px-6 py-3 rounded-2xl border-2 border-emerald-300 text-emerald-700 font-black text-xl shadow-sm">
            <div>Skor: <span id="score-val">0</span> ⭐</div>

            <div id="timer-box" class="bg-white px-4 py-1.5 rounded-full border-2 border-emerald-300 shadow-inner text-gray-800 transition-colors duration-300 flex items-center gap-2">
                ⏱️ <span id="timer-val">15</span> d
            </div>
            <div class="text-gray-600">Soal: <span id="question-idx">1</span>/10</div>
        </div>
        
        <div class="bg-emerald-50 p-6 rounded-3xl border-4 border-dashed border-emerald-200 mb-8">
            <h2 id="question-text" class="text-3xl md:text-4xl font-black text-gray-700 tracking-wide">3 + 2 = ?</h2>
        </div>

        <div class="grid grid-cols-2 gap-4" id="choices-container"></div>
        <div id="game-feedback" class="h-16 text-2xl font-black text-center mt-6 flex justify-center items-center"></div>
    </div>
</div>

<div id="back-arrow-menu" class="hidden fixed bottom-6 right-6 z-50 animate-bounce">
    <a href="{{ route('dashboard') }}" class="flex items-center justify-center w-16 h-16 bg-gradient-to-r from-emerald-400 to-teal-500 border-4 border-white text-white rounded-full shadow-2xl hover:scale-110 transform transition-all">
        <span class="text-3xl font-bold">➡️</span>
    </a>
</div>
@endsection

@push('scripts')
<script>
    const mathPool = [
        { q: 'Berapakah hasil dari 3 + 2 ?', a: '5', options: ['4', '5', '6', '7'] },
        { q: 'Ada 5 🍎 dimakan 2 🍎. Sisa berapakah apelnya?', a: '3', options: ['2', '3', '4', '1'] },
        { q: 'Berapakah hasil dari 8 - 4 ?', a: '4', options: ['4', '3', '5', '2'] },
        { q: 'Hitung jumlah bintang ini: ⭐⭐⭐ + ⭐⭐ = ?', a: '5', options: ['4', '5', '6', '7'] },
        { q: 'Jika kamu punya 4 🎈 dan diberi lagi 3 🎈, jumlahnya jadi?', a: '7', options: ['6', '7', '8', '9'] },
        { q: 'Berapakah hasil dari 10 - 5 ?', a: '5', options: ['4', '5', '6', '10'] },
        { q: 'Angka berapakah setelah angka 7?', a: '8', options: ['6', '8', '9', '10'] },
        { q: 'Angka berapakah sebelum angka 5?', a: '4', options: ['3', '4', '6', '7'] },
        { q: 'Berapakah jumlah kaki pada 2 ekor ayam? 🐓🐓', a: '4', options: ['2', '4', '6', '8'] },
        { q: 'Berapakah hasil dari 6 + 3 ?', a: '9', options: ['8', '9', '10', '7'] },
        { q: 'Ada 9 burung di pohon, lalu terbang 4 ekor. Sisa berapa?', a: '5', options: ['4', '5', '6', '3'] },
        { q: '7 + 3 = ?', a: '10', options: ['9', '10', '11', '8'] },
        { q: '9 - 6 = ?', a: '3', options: ['2', '3', '4', '5'] },
        { q: 'Berapakah jumlah jari di kedua tangan kita? 🖐️🖐️', a: '10', options: ['5', '10', '8', '20'] },
        { q: '1 + 1 + 1 = ?', a: '3', options: ['1', '2', '3', '4'] }
    ];
    
    let currentRound = 1, score = 0, wrongAttempts = 0, currentTarget = null, lockBoard = false;
    let timerInterval = null, timeLeft = 15;
    let shuffledMath = [];

    function switchPhaseToGame() {
        try { if (typeof playSound === 'function') playSound('snd-pop'); } catch(e){}
        document.getElementById('learning-phase').classList.add('hidden');
        document.getElementById('game-phase').classList.remove('hidden');
        // Acak pool soal dan ambil 10 soal
        shuffledMath = [...mathPool].sort(() => 0.5 - Math.random()).slice(0, 10);
        initRound();
    }

    function initRound() {
        if(currentRound > 10) { endGame(); return; }
        lockBoard = false; wrongAttempts = 0;
        document.getElementById('question-idx').innerText = currentRound;
        document.getElementById('game-feedback').innerText = '';

        clearInterval(timerInterval);
        timeLeft = 15;
        const timerVal = document.getElementById('timer-val');
        const timerBox = document.getElementById('timer-box');
        
        timerVal.innerText = timeLeft;
        timerBox.className = "bg-white px-4 py-1.5 rounded-full border-2 border-emerald-300 shadow-inner text-gray-800 transition-colors duration-300 flex items-center gap-2";

        timerInterval = setInterval(() => {
            timeLeft--;
            timerVal.innerText = timeLeft;
            if(timeLeft <= 5) {
                timerBox.classList.add('bg-red-100', 'text-red-600', 'border-red-400', 'animate-pulse');
            }
            if(timeLeft <= 0) {
                clearInterval(timerInterval);
                handleTimeOut();
            }
        }, 1000);

        currentTarget = shuffledMath[currentRound - 1];
        document.getElementById('question-text').innerText = currentTarget.q;

        const container = document.getElementById('choices-container'); container.innerHTML = '';
        let currentOptions = [...currentTarget.options];
        currentOptions.sort(() => 0.5 - Math.random()); // Acak posisi pilihan jawaban
        
        currentOptions.forEach(val => {
            const btn = document.createElement('button');
            btn.className = "w-full btn-kids-blue font-black text-3xl py-6 rounded-2xl bg-white text-gray-700 border-b-8 border-emerald-200 shadow-sm math-choice-btn hover:bg-emerald-50 hover:border-emerald-300 hover:-translate-y-1 active:translate-y-1 active:border-b-0 transition-all";
            btn.innerText = val;
            btn.addEventListener('click', () => checkAnswer(val, btn));
            container.appendChild(btn);
        });
    }

    function handleTimeOut() {
        if(lockBoard) return;
        lockBoard = true;
        const feedbackEl = document.getElementById('game-feedback');
        
        try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e){}
        feedbackEl.innerHTML = `<span class="text-red-500 font-bold">⏰ Waktu Habis! Jawaban: <b class="text-3xl text-emerald-600">${currentTarget.a}</b></span>`;
        
        document.querySelectorAll('.math-choice-btn').forEach(btn => {
            if(btn.innerText === currentTarget.a) btn.classList.add('bg-green-200', 'border-green-500', 'text-green-800');
        });
        
        setTimeout(() => { currentRound++; initRound(); }, 2500);
    }
    
    function checkAnswer(val, element) {
        if(lockBoard) return;
        const feedbackEl = document.getElementById('game-feedback');

        if(val === currentTarget.a) {
            lockBoard = true; 
            clearInterval(timerInterval); // Hentikan timer jika jawaban benar
            try { if (typeof playSound === 'function') playSound('snd-correct'); } catch(e){}
            feedbackEl.innerHTML = '<span class="text-green-500 animate-bounce font-black">🎉 HEBAT! JAWABAN BENAR! ⭐</span>';
            element.classList.replace('border-emerald-200', 'border-green-500');
            element.classList.add('bg-green-100', 'text-green-700');
            score += 10; document.getElementById('score-val').innerText = score;
            setTimeout(() => { currentRound++; initRound(); }, 1500);
        } else {
            wrongAttempts++; element.classList.add('opacity-30', 'pointer-events-none');
            try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e){}
            
            if(wrongAttempts >= 2) {
                lockBoard = true;
                clearInterval(timerInterval); // Hentikan timer jika sudah salah 2x
                feedbackEl.innerHTML = `<span class="text-red-500 font-bold">🤔 Jawaban benar adalah: <b class="text-3xl text-emerald-600">${currentTarget.a}</b></span>`;
                document.querySelectorAll('.math-choice-btn').forEach(btn => {
                    if(btn.innerText === currentTarget.a) btn.classList.add('bg-green-200', 'border-green-500', 'text-green-800');
                });
                setTimeout(() => { currentRound++; initRound(); }, 2500);
            } else { 
                // Timer tetap berjalan untuk kesempatan ke-2
                feedbackEl.innerHTML = '<span class="text-orange-500 font-black">❌ Salah, Coba 1 kali lagi!</span>';
                element.animate([{ transform: 'translateX(-5px)' }, { transform: 'translateX(5px)' }], { duration: 100, iterations: 2 });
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
            body: JSON.stringify({ game_type: 'math', points: score })
        }).then(() => {
            Swal.fire({ 
                title: '🎉 Luar Biasa!', 
                text: `Selamat, Kamu menyelesaikan Kuis Matematika dengan nilai ${score} ⭐!`, 
                icon: 'success', 
                confirmButtonColor: '#10B981' 
            });
        });
    }
</script>
@endpush