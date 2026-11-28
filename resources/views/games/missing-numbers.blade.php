@extends('layouts.kids')

@section('content')
<div class="max-w-3xl mx-auto">
    <div id="learning-phase" class="kids-card p-6 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl">
        <h1 class="text-3xl font-black text-orange-600 mb-2">🔢 Melatih Urutan Angka</h1>
        <p class="text-md font-bold text-gray-500 mb-6">Ayo lengkapi ular angka rumpang sebelum waktu 15 detik habis! ⏱️</p>
        <div class="flex flex-wrap justify-center gap-3 p-4 bg-orange-50 rounded-2xl border-2 border-dashed border-orange-300 text-2xl font-black text-orange-600 shadow-inner">
            <span>1 ➡️</span><span>2 ➡️</span><span>3 ➡️</span><span>4 ➡️</span><span>5 ➡️</span><span>6 ➡️</span><span>7 ➡️</span><span>8 ➡️</span><span>9 ➡️</span><span>10 🌟</span>
        </div>
        <button onclick="switchPhaseToGame()" class="btn-kids-violet mt-8 text-xl font-black px-12 py-4 bg-orange-400 border-orange-500 shadow-orange-600">Mulai Kuis Ular Angka! 🚀</button>
    </div>

    <div id="game-phase" class="kids-card p-6 text-center bg-white/90 rounded-[3rem] border-4 border-white shadow-2xl hidden relative">
        <div class="flex justify-between items-center mb-6 bg-orange-100 px-6 py-2 rounded-2xl border-2 border-orange-300 text-orange-700 font-black text-xl shadow-sm">
            <div>Skor: <span id="score-val">0</span> ⭐</div>
            <div id="timer-box" class="bg-rose-500 text-white px-4 py-1.5 rounded-full border-2 border-white shadow-md text-md flex items-center gap-1.5 transition-all duration-300">⏱️ <span id="timer-val">15</span> d</div>
            <div class="text-gray-600">Soal: <span id="question-idx">1</span>/10</div>
        </div>
        
        <h2 class="text-2xl font-black text-gray-700 mb-6">Lengkapi Angka Rumpang yang Kosong ( ? )</h2>
        <div class="flex justify-center items-center gap-4 text-4xl font-black my-8 bg-amber-50 p-6 rounded-2xl border-2 border-amber-200 max-w-sm mx-auto shadow-inner">
            <span id="num-before">1</span>
            <span class="text-orange-500">➡️</span>
            <span class="w-16 h-16 border-4 border-dotted border-orange-400 bg-white rounded-xl flex items-center justify-center text-purple-600 animate-pulse">?</span>
            <span class="text-orange-500">➡️</span>
            <span id="num-after">3</span>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 justify-items-center" id="choices-container"></div>
        <div id="game-feedback" class="h-16 text-2xl font-black text-center mt-4 flex justify-center items-center"></div>
    </div>
</div>

<div id="back-arrow-menu" class="hidden fixed bottom-6 right-6 z-50 animate-bounce">
    <a href="{{ route('dashboard') }}" class="flex items-center justify-center w-16 h-16 bg-gradient-to-r from-violet-500 to-indigo-500 border-4 border-white text-white rounded-full shadow-2xl"><span class="text-3xl font-bold">➡️</span></a>
</div>
@endsection

@push('scripts')
<script>
    let currentRound = 1, score = 0, wrongAttempts = 0, correctAnswer = 0, lockBoard = false;
    let timerInterval = null, timeLeft = 15;

    function switchPhaseToGame() {
        try { if (typeof playSound === 'function') playSound('snd-pop'); } catch(e){}
        document.getElementById('learning-phase').classList.add('hidden');
        document.getElementById('game-phase').classList.remove('hidden');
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

        correctAnswer = Math.floor(Math.random() * 8) + 2;
        document.getElementById('num-before').innerText = correctAnswer - 1;
        document.getElementById('num-after').innerText = correctAnswer + 1;

        let choices = [correctAnswer];
        while(choices.length < 4) {
            let fake = Math.floor(Math.random() * 10) + 1;
            if(!choices.includes(fake)) choices.push(fake);
        }
        choices.sort(() => 0.5 - Math.random());

        const container = document.getElementById('choices-container'); container.innerHTML = '';
        choices.forEach(val => {
            const btn = document.createElement('button');
            btn.className = "w-20 h-20 text-3xl font-black bg-white rounded-2xl border-4 border-orange-200 text-gray-700 option-btn flex items-center justify-center num-btn";
            btn.innerText = val;
            btn.addEventListener('click', () => checkAnswer(val, btn));
            container.appendChild(btn);
        });
    }

    function handleTimeOut() {
        if(lockBoard) return; lockBoard = true; clearInterval(timerInterval);
        try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e){}
        document.getElementById('game-feedback').innerHTML = `<span class="text-red-500 font-bold animate-pulse">⏰ Waktu Habis! Jawabannya: <b class="text-3xl">${correctAnswer}</b></span>`;
        document.querySelectorAll('.num-btn').forEach(btn => {
            if(parseInt(btn.innerText) === correctAnswer) btn.classList.add('bg-green-200', 'border-green-500');
        });
        setTimeout(() => { currentRound++; initRound(); }, 2500);
    }

    function checkAnswer(val, element) {
        if(lockBoard) return;
        const feedbackEl = document.getElementById('game-feedback');

        if(val === correctAnswer) {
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
                feedbackEl.innerHTML = `<span class="text-red-500 font-bold">🤔 Angka yang tepat: <b class="text-3xl text-orange-600">${correctAnswer}</b></span>`;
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
            body: JSON.stringify({ game_type: 'missing-numbers', points: score })
        }).then(() => {
            Swal.fire({ title: '🎉 Hebat!', text: 'Kuis Angka Rumpang Selesai!', icon: 'success' });
        });
    }
</script>
@endpush