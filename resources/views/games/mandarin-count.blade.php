@extends('layouts.kids')

@section('content')
<div class="max-w-4xl mx-auto">
    <div id="learning-phase" class="kids-card p-6 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl">
        <h1 class="text-3xl font-black text-red-600 mb-2">Kamus Angka Mandarin 1 - 10</h1>
        <p class="text-md font-bold text-gray-500 mb-6">Yuk sebutkan angka Hanzi 1 sampai 10 bersama-sama! 🏮</p>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 p-4 bg-red-50 rounded-2xl border border-red-200 text-center font-black text-gray-700">
            <div class="bg-white p-2 rounded-xl shadow-sm">1 = 一 (Yī)</div>
            <div class="bg-white p-2 rounded-xl shadow-sm">2 = 二 (Èr)</div>
            <div class="bg-white p-2 rounded-xl shadow-sm">3 = 三 (Sān)</div>
            <div class="bg-white p-2 rounded-xl shadow-sm">4 = 四 (Sì)</div>
            <div class="bg-white p-2 rounded-xl shadow-sm">5 = 五 (Wǔ)</div>
            <div class="bg-white p-2 rounded-xl shadow-sm">6 = 六 (Liù)</div>
            <div class="bg-white p-2 rounded-xl shadow-sm">7 = 七 (Qī)</div>
            <div class="bg-white p-2 rounded-xl shadow-sm">8 = 八 (Bā)</div>
            <div class="bg-white p-2 rounded-xl shadow-sm">9 = 九 (Jiǔ)</div>
            <div class="bg-white p-2 rounded-xl shadow-sm">10 = 十 (Shí)</div>
        </div>
        <button onclick="switchPhaseToGame()" class="btn-kids-violet mt-8 text-xl font-black px-12 py-4 bg-red-500 border-red-600 shadow-red-700">Mulai Kuis Mandarin! 🚀</button>
    </div>

    <div id="game-phase" class="kids-card p-6 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl hidden relative">
        <div class="flex justify-between items-center mb-6 bg-red-100/80 px-6 py-3 rounded-2xl border-2 border-red-200 text-red-700 font-black text-xl shadow-sm">
            <div>Skor: <span id="score-val">0</span> ⭐️</div>
            <div id="timer-box" class="bg-rose-500 text-white px-4 py-1.5 rounded-full border-2 border-white shadow-md text-md flex items-center gap-1.5 transition-all duration-300">⏱️ <span id="timer-val">15</span> d</div>
            <div class="text-gray-600">Soal: <span id="question-idx">1</span>/10</div>
        </div>

        <h2 class="text-2xl font-black text-gray-700 mb-4">Manakah lambang tulisan Hanzi untuk angka:</h2>
        <div id="number-target" class="text-6xl font-black text-red-500 my-6 animate-pulse">...</div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-6 my-8" id="choices-container"></div>
        <div id="game-feedback" class="h-16 text-2xl font-black text-center mt-4 flex justify-center items-center"></div>
    </div>
</div>

<div id="back-arrow-menu" class="hidden fixed bottom-6 right-6 z-50 animate-bounce">
    <a href="{{ route('dashboard') }}" class="flex items-center justify-center w-16 h-16 bg-gradient-to-r from-violet-500 to-indigo-500 border-4 border-white text-white rounded-full shadow-2xl"><span class="text-3xl font-bold">➡️</span></a>
</div>
@endsection

@push('scripts')
<script>
    const mandarinPool = [
        { num: 1, hanzi: '一', pinyin: 'Yī' }, { num: 2, hanzi: '二', pinyin: 'Èr' },
        { num: 3, hanzi: '三', pinyin: 'Sān' }, { num: 4, hanzi: '四', pinyin: 'Sì' },
        { num: 5, hanzi: '五', pinyin: 'Wǔ' }, { num: 6, hanzi: '六', pinyin: 'Liù' },
        { num: 7, hanzi: '七', pinyin: 'Qī' }, { num: 8, hanzi: '八', pinyin: 'Bā' },
        { num: 9, hanzi: '九', pinyin: 'Jiǔ' }, { num: 10, hanzi: '十', pinyin: 'Shí' }
    ];
    let currentRound = 1, score = 0, wrongAttempts = 0, currentTarget = null, lockBoard = false;
    let timerInterval = null, timeLeft = 15, shuffledMandarinPool = [];

    function switchPhaseToGame() {
        try { if (typeof playSound === 'function') playSound('snd-pop'); } catch(e) {}
        document.getElementById('learning-phase').classList.add('hidden');
        document.getElementById('game-phase').classList.remove('hidden');
        shuffledMandarinPool = [...mandarinPool].sort(() => 0.5 - Math.random());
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
        timerBox.className = "bg-rose-500 text-white px-4 py-1.5 rounded-full border-2 border-blue shadow-md text-md flex items-center gap-1.5 transition-all duration-300";

        timerInterval = setInterval(() => {
            timeLeft--; timerVal.innerText = timeLeft;
            if(timeLeft <= 5) { timerBox.classList.toggle('bg-red-600'); timerBox.classList.toggle('scale-105'); }
            if(timeLeft <= 0) { handleTimeOut(); }
        }, 1000);

        currentTarget = shuffledMandarinPool[currentRound - 1];
        document.getElementById('number-target').innerText = `${currentTarget.num} (${currentTarget.pinyin})`;

        let choices = [currentTarget.hanzi];
        while(choices.length < 4) {
            let fake = mandarinPool[Math.floor(Math.random() * mandarinPool.length)].hanzi;
            if(!choices.includes(fake)) choices.push(fake);
        }
        choices.sort(() => 0.5 - Math.random());

        const container = document.getElementById('choices-container'); container.innerHTML = '';
        choices.forEach(val => {
            const btn = document.createElement('button');
            btn.className = "w-24 h-24 text-4xl bg-white rounded-2xl border-4 border-red-200 font-black text-gray-700 flex items-center justify-center pop-hover option-btn shadow-md mandarin-btn";
            btn.innerText = val;
            btn.addEventListener('click', () => checkAnswer(val, btn));
            container.appendChild(btn);
        });
    }

    function handleTimeOut() {
        if(lockBoard) return; lockBoard = true; clearInterval(timerInterval);
        try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e){}
        document.getElementById('game-feedback').innerHTML = `<span class="text-red-500 font-bold animate-pulse">⏰ Waktu Habis! Karakter tepat: <b>${currentTarget.hanzi}</b></span>`;
        document.querySelectorAll('.mandarin-btn').forEach(btn => {
            if(btn.innerText === currentTarget.hanzi) btn.classList.add('bg-green-200', 'border-green-500');
        });
        setTimeout(() => { currentRound++; initRound(); }, 2500);
    }

    function checkAnswer(val, element) {
        if(lockBoard) return;
        const feedbackEl = document.getElementById('game-feedback');

        if(val === currentTarget.hanzi) {
            lockBoard = true; clearInterval(timerInterval);
            try { if (typeof playSound === 'function') playSound('snd-correct'); } catch(e) {}
            feedbackEl.innerHTML = '<span class="text-green-500 font-black animate-bounce">🎉 ZHĒN BÀNG! BENAR! ⭐</span>';
            score += 10; document.getElementById('score-val').innerText = score;
            setTimeout(() => { currentRound++; initRound(); }, 1500);
        } else {
            wrongAttempts++; element.classList.add('opacity-30', 'pointer-events-none');
            try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e) {}
            if(wrongAttempts >= 2) {
                lockBoard = true; clearInterval(timerInterval);
                feedbackEl.innerHTML = `<span class="text-red-500 font-bold">🤔 Hanzi tepat: <b class="text-3xl text-red-600">${currentTarget.hanzi}</b></span>`;
                setTimeout(() => { currentRound++; initRound(); }, 2500);
            } else {
                feedbackEl.innerHTML = '<span class="text-red-500 font-black">❌ Salah, Coba 1 kali lagi!</span>';
            }
        }
    }

    function endGame() {
        clearInterval(timerInterval);
        try { if (typeof playSound === 'function') playSound('snd-win'); } catch(e) {}
        document.getElementById('back-arrow-menu').classList.remove('hidden');
        fetch("{{ route('game.save-score') }}", {
            method: "POST",
            headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
            body: JSON.stringify({ game_type: 'mandarin-count', points: score })
        }).then(() => {
            Swal.fire({ title: '🎉 Hore!', text: `Kuis Mandarin Selesai dengan ${score} Bintang!`, icon: 'success' });
        });
    }
</script>
@endpush