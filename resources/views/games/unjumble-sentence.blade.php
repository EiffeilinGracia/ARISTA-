@extends('layouts.kids')

@section('content')
<div class="max-w-4xl mx-auto">
    <div id="learning-phase" class="kids-card p-6 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl">
        <h1 class="text-3xl font-black text-pink-600 mb-2">🔀 Belajar Menyusun Kalimat</h1>
        <p class="text-md font-bold text-gray-500 mb-6">Yuk rapikan kata acak sebelum waktu 15 detik habis! ⏱️</p>
        <div class="bg-pink-50 p-4 rounded-xl inline-block text-left font-bold text-gray-700 border border-pink-200 shadow-inner">
            Contoh: "<span class="text-red-500">Makan - Budi - Nasi</span>" ➡️ <span class="text-pink-600 font-black">Budi Makan Nasi</span>!
        </div>
        <br>
        <button onclick="switchPhaseToGame()" class="btn-kids-violet mt-8 text-xl font-black px-12 py-4 bg-pink-500 border-pink-600 shadow-pink-700 hover:scale-105 transition-all">Ayo Rapikan Kalimat! 🚀</button>
    </div>

    <div id="game-phase" class="kids-card p-6 text-center bg-white/90 rounded-[3rem] border-4 border-white shadow-2xl hidden relative">
        <div class="flex justify-between items-center mb-6 bg-pink-100 px-6 py-3 rounded-2xl border-2 border-pink-300 text-pink-700 font-black text-xl shadow-sm">
            <div>Skor: <span id="score-val">0</span> ⭐</div>
            <div id="timer-box" class="bg-rose-500 text-white px-4 py-1.5 rounded-full border-2 border-white shadow-md text-md flex items-center gap-1.5 transition-all duration-300">
                ⏱️ <span id="timer-val">15</span> Detik
            </div>
            <div class="text-gray-600">Soal: <span id="question-idx">1</span>/10</div>
        </div>
        
        <h2 class="text-2xl font-black text-gray-600 mb-4">Urutan Kalimat yang Benar dari kata acak di bawah ini adalah:</h2>
        
        <div id="jumbled-box" class="text-2xl font-extrabold text-pink-600 bg-amber-50 py-4 px-8 rounded-2xl inline-block border-2 border-amber-200 mb-8 shadow-sm">...</div>
        
        <div class="grid grid-cols-1 gap-4" id="choices-container"></div>
        
        <div id="game-feedback" class="h-16 text-2xl font-black text-center mt-6 flex justify-center items-center"></div>
    </div>
</div>

<div id="back-arrow-menu" class="hidden fixed bottom-6 right-6 z-50 animate-bounce">
    <a href="{{ route('dashboard') }}" class="flex items-center justify-center w-16 h-16 bg-gradient-to-r from-violet-500 to-indigo-500 border-4 border-white text-white rounded-full shadow-2xl hover:scale-110 transition-transform">
        <span class="text-3xl font-bold">➡️</span>
    </a>
</div>
@endsection

@push('scripts')
<script>
 
    const unjumblePool = [
        { jumbled: 'suka - Apel - Saya 🍎', correct: 'Saya suka apel', options: ['Saya suka apel', 'apel suka Saya', 'Saya apel suka'] },
        { jumbled: 'nasi - Ibu - memasak 🍚', correct: 'Ibu memasak nasi', options: ['Ibu memasak nasi', 'nasi memasak Ibu', 'Ibu nasi memasak'] },
        { jumbled: 'bola - Adik - bermain ⚽', correct: 'Adik bermain bola', options: ['Adik bermain bola', 'bola bermain Adik', 'Adik bola bermain'] },
        { jumbled: 'buku - Budi - membaca 📖', correct: 'Budi membaca buku', options: ['Budi membaca buku', 'buku membaca Budi', 'Budi buku membaca'] },
        { jumbled: 'susu - Kucing - minum 🐱', correct: 'Kucing minum susu', options: ['Kucing minum susu', 'susu minum Kucing', 'Kucing susu minum'] }
    ];
    
    let currentRound = 1, score = 0, wrongAttempts = 0, currentTarget = null, lockBoard = false;
    let timerInterval = null, timeLeft = 15, shuffledSentences = [];

    function switchPhaseToGame() {
        try { if (typeof playSound === 'function') playSound('snd-pop'); } catch(e){}
        document.getElementById('learning-phase').classList.add('hidden');
        document.getElementById('game-phase').classList.remove('hidden');
        shuffledSentences = [...unjumblePool].sort(() => 0.5 - Math.random());
        initRound();
    }

    function initRound() {
        if(currentRound > shuffledSentences.length) { endGame(); return; }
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
                timerBox.classList.add('bg-red-600', 'scale-105', 'animate-pulse');
            }
            if(timeLeft <= 0) { handleTimeOut(); }
        }, 1000);

        currentTarget = shuffledSentences[currentRound - 1];
        document.getElementById('jumbled-box').innerText = currentTarget.jumbled;

        const container = document.getElementById('choices-container'); container.innerHTML = '';
        let currentOptions = [...currentTarget.options].sort(() => 0.5 - Math.random());
        
        currentOptions.forEach(val => {
            const btn = document.createElement('button');
            btn.className = "w-full btn-kids-blue text-lg font-black py-5 rounded-2xl text-left px-6 bg-white border-b-4 border-pink-200 text-gray-700 shadow-sm sentence-btn hover:-translate-y-1 hover:border-pink-300 active:translate-y-1 active:border-b-0 transition-all";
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
        
        document.getElementById('game-feedback').innerHTML = `<span class="text-red-500 font-bold animate-pulse">⏰ Waktu Habis! Benar: <b>${currentTarget.correct}</b></span>`;
        
        document.querySelectorAll('.sentence-btn').forEach(btn => {
            if(btn.innerText === currentTarget.correct) btn.classList.add('bg-green-100', 'border-green-400', 'text-green-700');
        });
        
        setTimeout(() => { currentRound++; initRound(); }, 2500);
    }

    function checkAnswer(val, element) {
        if(lockBoard) return;
        const feedbackEl = document.getElementById('game-feedback');

        if(val === currentTarget.correct) {
            lockBoard = true;
            clearInterval(timerInterval);
            try { if (typeof playSound === 'function') playSound('snd-correct'); } catch(e){}
            
            element.classList.replace('border-pink-200', 'border-green-400');
            element.classList.add('bg-green-100', 'text-green-700');
            
            feedbackEl.innerHTML = '<span class="text-green-500 animate-bounce font-black">🎉 SANGAT HEBAT! BENAR! ⭐</span>';
            score += 10; document.getElementById('score-val').innerText = score;
            setTimeout(() => { currentRound++; initRound(); }, 1500);
        } else {
            wrongAttempts++; element.classList.add('opacity-30', 'pointer-events-none');
            try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e){}
            
            if(wrongAttempts >= 2) {
                lockBoard = true;
                clearInterval(timerInterval);
                feedbackEl.innerHTML = `<span class="text-red-500 font-bold">🤔 Susunan yang benar: <b>${currentTarget.correct}</b></span>`;
                
                document.querySelectorAll('.sentence-btn').forEach(btn => {
                    if(btn.innerText === currentTarget.correct) btn.classList.add('bg-green-100', 'border-green-400', 'text-green-700');
                });
                
                setTimeout(() => { currentRound++; initRound(); }, 2500);
            } else { 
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
            body: JSON.stringify({ game_type: 'unjumble-sentence', points: score })
        }).then(() => {
            Swal.fire({ 
                title: '🎉 Luar Biasa!', 
                text: `Kamu berhasil menyusun kalimat dengan skor ${score} ⭐!`, 
                icon: 'success',
                confirmButtonColor: '#EC4899'
            });
        });
    }
</script>
@endpush