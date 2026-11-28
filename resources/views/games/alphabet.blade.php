@extends('layouts.kids')

@section('content')
<div class="max-w-5xl mx-auto">
    <div id="learning-phase" class="kids-card p-6 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl">
        <div class="text-6xl animate-bounce inline-block mb-2">🔤📢</div>
        <h1 class="text-4xl font-black text-indigo-700 mb-2">Kamus Abjad 2 Bahasa</h1>
        <p class="text-md font-bold text-gray-500 mb-6">Klik kartu huruf di bawah untuk mendengarkan suaranya dalam Bahasa Indonesia & Inggris! 🔊⏱️</p>

        <div id="learning-grid" class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-7 gap-4 p-5 bg-indigo-50 rounded-2xl border-2 border-dashed border-indigo-200 max-h-[450px] overflow-y-auto text-center font-bold text-gray-700 shadow-inner">
            </div>

        <button onclick="switchPhaseToGame()" class="btn-kids-violet mt-8 text-xl font-black px-12 py-4 bg-indigo-500 shadow-indigo-600 animate-pulse">Ayo Mulai Tantangan Kuis! 🚀</button>
    </div>

    <div id="game-phase" class="kids-card p-6 md:p-10 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl hidden relative">
        <div class="flex justify-between items-center mb-6 bg-indigo-100 px-6 py-3 rounded-2xl border-2 border-indigo-200 font-black text-xl shadow-sm">
            <div class="text-indigo-700">Skor: <span id="score-val">0</span> ⭐️</div>
            <div id="timer-box" class="bg-rose-500 text-white px-4 py-1.5 rounded-full border-2 border-white shadow-md text-md flex items-center gap-1.5 transition-all duration-300">
                ⏱️ <span id="timer-val">15</span> Detik
            </div>
            <div class="text-indigo-600">Soal: <span id="question-idx">1</span>/10</div>
        </div>

        <h2 class="text-2xl font-black text-gray-700 my-4 tracking-wide">Pilih pasangan huruf yang tepat untuk benda ini!</h2>
        
        <div class="bg-gradient-to-br from-indigo-50 to-purple-50 p-6 rounded-[2.5rem] border-4 border-dashed border-indigo-300 my-6 shadow-inner max-w-sm mx-auto cursor-pointer pop-hover" onclick="replayAudio()" title="Klik untuk mengulang suara!">
            <div id="target-emoji" class="text-7xl mb-3 animate-bounce">...</div>
            <div id="target-id" class="text-2xl font-black text-indigo-800 tracking-wider">...</div>
            <div id="target-en" class="text-lg font-bold text-purple-500 mt-1">...</div>
            <div class="text-xs text-gray-400 mt-4 flex items-center justify-center gap-1">🔊 <span class="italic">Klik papan untuk mengulang suara</span></div>
        </div>

        <div class="flex flex-wrap justify-center gap-4 sm:gap-6 my-8" id="options-container"></div>
        <div id="game-feedback" class="h-16 text-2xl font-black text-center mt-4 flex justify-center items-center"></div>
    </div>
</div>

<div id="back-arrow-menu" class="hidden fixed bottom-6 right-6 z-50 animate-bounce">
    <a href="{{ route('dashboard') }}" class="flex items-center justify-center w-16 h-16 bg-gradient-to-r from-violet-500 to-indigo-500 border-4 border-white text-white rounded-full shadow-2xl hover:scale-110 transform transition-all cursor-pointer">
        <span class="text-3xl font-bold">➡️</span>
    </a>
</div>
@endsection

@push('scripts')
<script>
    const alphabetPool = [
        { up: 'A', low: 'a', emoji: '🍎', name_id: 'Apel', name_en: 'Apple' },
        { up: 'B', low: 'b', emoji: '📖', name_id: 'Buku', name_en: 'Book' },
        { up: 'C', low: 'c', emoji: '🍒', name_id: 'Ceri', name_en: 'Cherry' },
        { up: 'D', low: 'd', emoji: '🦖', name_id: 'Dinosaurus', name_en: 'Dinosaur' },
        { up: 'E', low: 'e', emoji: '🦅', name_id: 'Elang', name_en: 'Eagle' },
        { up: 'F', low: 'f', emoji: '🦩', name_id: 'Flamingo', name_en: 'Flamingo' },
        { up: 'G', low: 'g', emoji: '🎸', name_id: 'Gitar', name_en: 'Guitar' },
        { up: 'H', low: 'h', emoji: '🚁', name_id: 'Helikopter', name_en: 'Helicopter' },
        { up: 'I', low: 'i', emoji: '🦎', name_id: 'Iguana', name_en: 'Iguana' },
        { up: 'J', low: 'j', emoji: '🧃', name_id: 'Jus', name_en: 'Juice' },
        { up: 'K', low: 'k', emoji: '🦘', name_id: 'Kanguru', name_en: 'Kangaroo' },
        { up: 'L', low: 'l', emoji: '🍋', name_id: 'Lemon', name_en: 'Lemon' },
        { up: 'M', low: 'm', emoji: '🍈', name_id: 'Melon', name_en: 'Melon' },
        { up: 'N', low: 'n', emoji: '🥷', name_id: 'Ninja', name_en: 'Ninja' },
        { up: 'O', low: 'o', emoji: '🦧', name_id: 'Orangutan', name_en: 'Orangutan' },
        { up: 'P', low: 'p', emoji: '🐼', name_id: 'Panda', name_en: 'Panda' },
        { up: 'Q', low: 'q', emoji: '📖', name_id: 'Quran', name_en: 'Quran' },
        { up: 'R', low: 'r', emoji: '🤖', name_id: 'Robot', name_en: 'Robot' },
        { up: 'S', low: 's', emoji: '🍓', name_id: 'Stroberi', name_en: 'Strawberry' },
        { up: 'T', low: 't', emoji: '⛺', name_id: 'Tenda', name_en: 'Tent' },
        { up: 'U', low: 'u', emoji: '🦄', name_id: 'Unicorn', name_en: 'Unicorn' },
        { up: 'V', low: 'v', emoji: '🏺', name_id: 'Vas', name_en: 'Vase' },
        { up: 'W', low: 'w', emoji: '🧇', name_id: 'Wafel', name_en: 'Waffle' },
        { up: 'X', low: 'x', emoji: '🎹', name_id: 'Xilofon', name_en: 'Xylophone' },
        { up: 'Y', low: 'y', emoji: '🪀', name_id: 'Yoyo', name_en: 'Yoyo' },
        { up: 'Z', low: 'z', emoji: '🦓', name_id: 'Zebra', name_en: 'Zebra' }
    ];

    let currentRound = 1, score = 0, wrongAttempts = 0, currentTarget = null, lockBoard = false;
    let timerInterval = null, timeLeft = 15, shuffledAlphabet = [];

    function speakAlphabet(letter, idText, enText) {
        try {
            window.speechSynthesis.cancel();
            
            let msgLetter = new SpeechSynthesisUtterance(letter);
            msgLetter.lang = 'id-ID'; 
            msgLetter.rate = 0.8;
            window.speechSynthesis.speak(msgLetter);

            let msgId = new SpeechSynthesisUtterance(idText);
            msgId.lang = 'id-ID'; 
            msgId.rate = 0.9;
            window.speechSynthesis.speak(msgId);

            let msgEn = new SpeechSynthesisUtterance(enText);
            msgEn.lang = 'en-US';
            msgEn.rate = 0.9;
            window.speechSynthesis.speak(msgEn);
            
            if (typeof playSound === 'function') playSound('snd-pop');
        } catch(e) {
            console.log("Browser tidak mendukung TTS");
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const grid = document.getElementById('learning-grid');
        alphabetPool.forEach(item => {
            grid.innerHTML += `
                <div onclick="speakAlphabet('${item.up}', '${item.name_id}', '${item.name_en}')" class="bg-white p-3 rounded-2xl border-b-4 border-indigo-200 shadow-sm flex flex-col items-center justify-between cursor-pointer hover:scale-105 hover:border-indigo-400 active:translate-y-1 active:border-b-0 transition-all h-full">
                    <div class="text-3xl font-black text-indigo-600 tracking-widest">${item.up}${item.low}</div>
                    <div class="text-4xl my-2 drop-shadow-md">${item.emoji}</div>
                    <div class="w-full flex flex-col gap-1">
                        <div class="text-[11px] font-bold text-gray-600 bg-gray-100 rounded px-1">${item.name_id}</div>
                        <div class="text-[10px] font-black text-purple-500 bg-purple-50 rounded px-1">${item.name_en}</div>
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
        
        shuffledAlphabet = [...alphabetPool].sort(() => 0.5 - Math.random());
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
        timerBox.className = "bg-rose-500 text-white px-4 py-1.5 rounded-full border-2 border-blue shadow-md text-md flex items-center gap-1.5 transition-all duration-300";

        timerInterval = setInterval(() => {
            timeLeft--;
            timerVal.innerText = timeLeft;
            if(timeLeft <= 5) {
                timerBox.classList.add('bg-red-600', 'scale-105');
                timerBox.classList.remove('bg-rose-500');
            }
            if(timeLeft <= 0) { handleTimeOut(); }
        }, 1000);

        currentTarget = shuffledAlphabet[currentRound - 1];
        document.getElementById('target-emoji').innerText = currentTarget.emoji;
        document.getElementById('target-id').innerText = `ID: ${currentTarget.name_id}`;
        document.getElementById('target-en').innerText = `EN: ${currentTarget.name_en}`;

        replayAudio();

        let options = [currentTarget];
        while(options.length < 4) {
            let fake = alphabetPool[Math.floor(Math.random() * alphabetPool.length)];
            if(!options.find(o => o.up === fake.up)) options.push(fake);
        }
        options.sort(() => 0.5 - Math.random());

        const container = document.getElementById('options-container'); 
        container.innerHTML = '';
        options.forEach(opt => {
            const btn = document.createElement('div');
            btn.className = "w-24 h-24 rounded-2xl border-b-8 border-indigo-200 bg-white shadow-xl cursor-pointer flex items-center justify-center text-4xl font-black text-indigo-600 hover:scale-105 active:border-b-0 active:translate-y-2 transition-all";
            btn.innerText = `${opt.up}${opt.low}`; 
            btn.dataset.letter = opt.up;
            btn.addEventListener('click', function() { checkAnswer(this.dataset.letter, btn); });
            container.appendChild(btn);
        });
    }

    function replayAudio() {
        if(!currentTarget || lockBoard) return;
        try {
            window.speechSynthesis.cancel();
            let msgId = new SpeechSynthesisUtterance("Cari huruf untuk " + currentTarget.name_id);
            msgId.lang = 'id-ID';
            window.speechSynthesis.speak(msgId);
        } catch(e) {}
    }

    function handleTimeOut() {
        if(lockBoard) return;
        lockBoard = true;
        clearInterval(timerInterval);
        window.speechSynthesis.cancel();

        try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e) {}
        
        const feedbackEl = document.getElementById('game-feedback');
        feedbackEl.innerHTML = `<span class="text-red-500 font-black animate-pulse">⏰ Waktu Habis! Jawabannya: <b class="text-3xl text-indigo-600">${currentTarget.up}${currentTarget.low}</b></span>`;
        
        setTimeout(() => { currentRound++; initRound(); }, 2500);
    }

    function checkAnswer(selectedLetter, element) {
        if(lockBoard) return;
        const feedbackEl = document.getElementById('game-feedback');

        if(selectedLetter === currentTarget.up) {
            lockBoard = true;
            clearInterval(timerInterval);
            window.speechSynthesis.cancel();

            element.classList.replace('border-indigo-200', 'border-green-500');
            element.classList.replace('text-indigo-600', 'text-green-500');
            
            try { if (typeof playSound === 'function') playSound('snd-correct'); } catch(e) {}
            feedbackEl.innerHTML = '<span class="text-green-500 font-black animate-bounce">🎉 HEBAT! JAWABAN BENAR! ⭐</span>';
            score += 10;
            document.getElementById('score-val').innerText = score;
            setTimeout(() => { currentRound++; initRound(); }, 1500);
        } else {
            wrongAttempts++;
            element.style.opacity = '0.3';
            element.style.pointerEvents = 'none';
            try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e) {}

            if(wrongAttempts >= 2) {
                lockBoard = true;
                clearInterval(timerInterval);
                window.speechSynthesis.cancel();

                feedbackEl.innerHTML = `<span class="text-red-500 font-bold">🤔 Kesempatan Habis! Hurufnya: <b class="text-3xl text-indigo-600">${currentTarget.up}${currentTarget.low}</b></span>`;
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

        fetch("{{ route('game.save-score') }}", {
            method: "POST",
            headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
            body: JSON.stringify({ game_type: 'alphabet', points: score })
        }).then(() => {
            Swal.fire({
                title: '🎉 Luar Biasa Hebat! 🎉',
                text: `Kamu menyelesaikan Kuis Abjad dengan nilai ${score} Bintang!`,
                icon: 'success',
                confirmButtonColor: '#6366F1'
            });
        });
    }
</script>
@endpush