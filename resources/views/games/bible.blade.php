@extends('layouts.kids')

@section('content')
<div class="max-w-3xl mx-auto">
    <div id="learning-phase" class="kids-card p-6 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl">
        <h1 class="text-3xl font-black text-amber-600 mb-2">⛪ Mengenal Tokoh Alkitab</h1>
        <p class="text-md font-bold text-gray-500 mb-6">Mari membaca kisah pahlawan iman! Jawab kuisnya secepat mungkin sebelum waktu habis! ⏱️</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-left font-bold text-gray-600 bg-amber-50 p-4 rounded-xl border border-dashed border-amber-300 max-h-[250px] overflow-y-auto">
            <p>🚢 <b>Nabi Nuh:</b> Membuat bahtera perahu besar air bah.</p>
            <p>🦁 <b>Daniel:</b> Selamat dari gua singa buas.</p>
            <p>🪵 <b>Daud:</b> Mengalahkan raksasa Goliat dengan ketapel.</p>
            <p>📜 <b>Musa:</b> Membelah Laut Merah dengan tongkat.</p>
            <p>🐋 <b>Yunus:</b> Ditelan ikan besar selama tiga hari.</p>
            <p>💪 <b>Samson:</b> Pria sangat kuat karena rambutnya.</p>
            <p>👩 <b>Maria:</b> Ibu yang melahirkan Tuhan Yesus.</p>
            <p>⭐ <b>Abraham:</b> Ayah dari banyak bangsa.</p>
            <p>🙏 <b>Samuel:</b> Anak yang melayani Tuhan di bait suci sejak kecil.</p>
            <p>✨ <b>Yesus:</b> Lahir di kandang di Betlehem, memberi makan 5000 orang dengan 5 roti dan 2 ikan.</p>
        </div>
        <button onclick="switchPhaseToGame()" class="btn-kids-blue mt-8 text-xl font-black px-12 py-4 bg-amber-500 border-amber-600">Ayo Ikut Kuis Alkitab! 🚀</button>
    </div>

    <div id="game-phase" class="kids-card p-6 text-center bg-white/90 rounded-[3rem] border-4 border-white shadow-2xl hidden relative">
        <div class="flex justify-between items-center mb-6 bg-amber-100 px-6 py-3 rounded-2xl border-2 border-amber-300 text-amber-700 font-black text-xl shadow-sm">
            <div>Skor: <span id="score-val">0</span> ⭐</div>
            <div id="timer-box" class="bg-rose-500 text-white px-4 py-1.5 rounded-full border-2 border-white shadow-md text-md flex items-center gap-1.5 transition-all duration-300">
                ⏱️ <span id="timer-val">15</span> Detik
            </div>
            <div class="text-gray-600">Soal: <span id="question-idx">1</span>/10</div>
        </div>
        <h2 id="question-text" class="text-2xl font-black text-gray-700 mb-8">Siapakah tokoh Alkitab yang...</h2>
        <div class="grid grid-cols-1 gap-3" id="choices-container"></div>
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
    const biblePool = [
    { q: 'Siapakah nama nabi pahlawan iman yang membuat perahu besar penyelamat hewan dari air bah?', a: 'Nabi Nuh 🚢', options: ['Nabi Nuh 🚢', 'Daud 🪵', 'Daniel 🦁', 'Musa 📜'] },
    { q: 'Siapakah pemuda pemberani yang selamat dari terkaman hewan buas di dalam gua singa?', a: 'Daniel 🦁', options: ['Daniel 🦁', 'Nabi Nuh 🚢', 'Musa 📜', 'Yusuf 🧥'] },
    { q: 'Siapakah anak gembala kecil pemberani yang berhasil mengalahkan raksasa Goliat?', a: 'Daud 🪵', options: ['Daud 🪵', 'Musa 📜', 'Yunus 🐋', 'Samson 💪'] },
    { q: 'Siapakah tokoh yang memimpin bangsa Israel keluar dari Mesir dan membelah Laut Merah?', a: 'Musa 📜', options: ['Musa 📜', 'Daniel 🦁', 'Daud 🪵', 'Nabi Nuh 🚢'] },
    { q: 'Siapakah nabi yang ditelan ikan besar selama tiga hari?', a: 'Yunus 🐋', options: ['Yunus 🐋', 'Daud 🪵', 'Daniel 🦁', 'Musa 📜'] },
    { q: 'Siapakah pria yang sangat kuat karena rambutnya?', a: 'Samson 💪', options: ['Samson 💪', 'Yusuf 🧥', 'Daud 🪵', 'Yunus 🐋'] },
    { q: 'Siapakah ibu yang melahirkan Tuhan Yesus?', a: 'Maria 👩', options: ['Maria 👩', 'Rut 🌾', 'Ester 👑', 'Sara 👶'] },
    { q: 'Siapakah ayah dari banyak bangsa?', a: 'Abraham ⭐', options: ['Abraham ⭐', 'Musa 📜', 'Daud 🪵', 'Yusuf 🧥'] },
    { q: 'Siapakah anak yang melayani Tuhan di bait suci sejak kecil?', a: 'Samuel 🙏', options: ['Samuel 🙏', 'Daud 🪵', 'Daniel 🦁', 'Yusuf 🧥'] },
    { q: 'Siapakah yang lahir di kandang di Betlehem?', a: 'Yesus ✨', options: ['Yesus ✨', 'Yohanes 📖', 'Petrus 🚶‍♂️', 'Samuel 🙏'] },
    { q: 'Siapakah yang memberi makan 5000 orang dengan 5 roti dan 2 ikan?', a: 'Yesus ✨', options: ['Yesus ✨', 'Petrus 🚶‍♂️', 'Yohanes 📖', 'Musa 📜'] },
    { q: 'Siapakah yang dilempar ke gua singa tetapi tetap selamat?', a: 'Daniel 🦁', options: ['Daniel 🦁', 'Yunus 🐋', 'Daud 🪵', 'Yusuf 🧥'] }
    ];
    let currentRound = 1, score = 0, wrongAttempts = 0, currentTarget = null, lockBoard = false;
    let timerInterval = null, timeLeft = 15, shuffledBible = [];

    function switchPhaseToGame() {
        try { if (typeof playSound === 'function') playSound('snd-pop'); } catch(e){}
        document.getElementById('learning-phase').classList.add('hidden');
        document.getElementById('game-phase').classList.remove('hidden');
        shuffledBible = [...biblePool].sort(() => 0.5 - Math.random());
        initRound();
    }

    function initRound() {
        if(currentRound > 10 || currentRound > shuffledBible.length) { endGame(); return; }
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

        currentTarget = shuffledBible[currentRound - 1];
        document.getElementById('question-text').innerText = currentTarget.q;

        const container = document.getElementById('choices-container'); container.innerHTML = '';
        let currentOptions = [...currentTarget.options].sort(() => 0.5 - Math.random());
        currentOptions.forEach(val => {
            const btn = document.createElement('button');
            btn.className = "w-full btn-kids-blue font-black py-4 rounded-xl text-md text-left px-6 bg-white text-gray-700 border border-amber-200 shadow-sm bible-choice-btn transition-all";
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
        document.getElementById('game-feedback').innerHTML = `<span class="text-red-500 font-bold animate-pulse">⏰ Waktu Habis! Jawaban tepat: <b>${currentTarget.a}</b></span>`;
        document.querySelectorAll('.bible-choice-btn').forEach(btn => {
            if(btn.innerText === currentTarget.a) btn.classList.add('bg-green-200', 'border-green-500');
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
            feedbackEl.innerHTML = '<span class="text-green-500 animate-bounce font-black">🎉 AMIN! JAWABANMU TEPAT! ⭐</span>';
            score += 10; document.getElementById('score-val').innerText = score;
            setTimeout(() => { currentRound++; initRound(); }, 1500);
        } else {
            wrongAttempts++; element.classList.add('opacity-30', 'pointer-events-none');
            try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e){}
            if(wrongAttempts >= 2) {
                lockBoard = true;
                clearInterval(timerInterval);
                feedbackEl.innerHTML = `<span class="text-red-500">🤔 Tokoh yang benar: <b>${currentTarget.a}</b></span>`;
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
            body: JSON.stringify({ game_type: 'bible', points: score })
        }).then(() => {
            Swal.fire({ title: '🎉 Sukses!', text: 'Kuis Alkitab Selesai!', icon: 'success' });
        });
    }
</script>
@endpush