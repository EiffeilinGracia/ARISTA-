@extends('layouts.kids')

@section('content')
<div class="max-w-4xl mx-auto">
    <div id="learning-phase" class="kids-card p-6 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl">
        <div class="text-6xl animate-bounce inline-block mb-2">📝✨</div>
        <h1 class="text-4xl font-black text-fuchsia-600 mb-2">Melengkapi Kalimat</h1>
        <p class="text-md font-bold text-gray-500 mb-6">Pilih kata yang tepat untuk melengkapi bagian yang kosong! ⏱️</p>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 bg-fuchsia-50 rounded-2xl border-2 border-dashed border-fuchsia-200 text-left font-bold text-gray-700 shadow-inner">
            <div class="bg-white p-4 rounded-xl shadow-sm border-2 border-white">"Adik minum <b class="text-fuchsia-500">___</b> 🥛" ➡️ <span class="text-green-500">Susu</span></div>
            <div class="bg-white p-4 rounded-xl shadow-sm border-2 border-white">"Burung terbang di <b class="text-fuchsia-500">___</b> ☁️" ➡️ <span class="text-green-500">Langit</span></div>
            <div class="bg-white p-4 rounded-xl shadow-sm border-2 border-white">"Siswa menulis dengan <b class="text-fuchsia-500">___</b> ✏️" ➡️ <span class="text-green-500">Pensil</span></div>
            <div class="bg-white p-4 rounded-xl shadow-sm border-2 border-white">"Kita memakai <b class="text-fuchsia-500">___</b> di kaki 👟" ➡️ <span class="text-green-500">Sepatu</span></div>
        </div>
        
        <button onclick="switchPhaseToGame()" class="btn-kids-violet mt-8 text-xl font-black px-12 py-4 bg-fuchsia-500 border-fuchsia-600 shadow-shadow animate-pulse">Ayo Mulai Kuis! 🚀</button>
    </div>

    <div id="game-phase" class="kids-card p-6 text-center bg-white/90 rounded-[3rem] border-4 border-white shadow-2xl hidden relative">
        <div class="flex justify-between items-center mb-6 bg-fuchsia-100 px-6 py-3 rounded-2xl border-2 border-fuchsia-300 text-fuchsia-700 font-black text-xl shadow-sm">
            <div>Skor: <span id="score-val">0</span> ⭐</div>
            <div id="timer-box" class="bg-white px-4 py-1.5 rounded-full border-2 border-fuchsia-300 shadow-inner text-gray-800 transition-colors duration-300 flex items-center gap-1.5">
                ⏱️ <span id="timer-val">15</span> d
            </div>
            <div class="text-gray-600">Soal: <span id="question-idx">1</span>/10</div>
        </div>
        
        <h2 class="text-xl font-black text-gray-600 mb-6">Lengkapi kata yang hilang:</h2>
        
        <div id="blank-sentence-box" class="text-2xl md:text-3xl font-extrabold text-fuchsia-700 bg-amber-50 py-8 px-8 rounded-3xl inline-block border-4 border-dashed border-amber-200 mb-8 shadow-sm">
            ...
        </div>
        
        <div class="grid grid-cols-2 gap-4" id="choices-container"></div>
        
        <div id="game-feedback" class="h-16 text-2xl font-black text-center mt-6 flex justify-center items-center"></div>
    </div>
</div>

<div id="back-arrow-menu" class="hidden fixed bottom-6 right-6 z-50 animate-bounce">
    <a href="{{ route('dashboard') }}" class="flex items-center justify-center w-16 h-16 bg-gradient-to-r from-violet-500 to-indigo-500 border-4 border-white text-white rounded-full shadow-2xl hover:scale-110 transform transition-all">
        <span class="text-3xl font-bold">➡️</span>
    </a>
</div>
@endsection

@push('scripts')
<script>
    const sentencePool = [
        { q: 'Adik menangis karena ingin minum ___ 🥛', a: 'Susu', options: ['Susu', 'Nasi', 'Sepatu', 'Buku'] },
        { q: 'Setiap pagi Ayah selalu membaca ___ 📰', a: 'Koran', options: ['Koran', 'Ikan', 'Susu', 'Bola'] },
        { q: 'Ibu sedang memotong ___ di dapur 🥘', a: 'Sayur', options: ['Sayur', 'Meja', 'Topi', 'Roti'] },
        { q: 'Kakak berkeringat setelah bermain ___ ⚽', a: 'Bola', options: ['Bola', 'Baju', 'Tas', 'Piring'] },
        { q: 'Burung elang itu terbang tinggi di ___ ☁️', a: 'Langit', options: ['Langit', 'Tanah', 'Air', 'Rumah'] },
        { q: 'Siswa menulis pelajaran menggunakan ___ ✏️', a: 'Pensil', options: ['Pensil', 'Sendok', 'Batu', 'Gigi'] },
        { q: 'Kucing itu berlari karena takut pada ___ 🐶', a: 'Anjing', options: ['Anjing', 'Apel', 'Bunga', 'Awan'] },
        { q: 'Ikan mas itu berenang di dalam ___ 💧', a: 'Air', options: ['Air', 'Pasir', 'Api', 'Asap'] },
        { q: 'Ayam berkokok karena matahari terbit di waktu ___ 🌅', a: 'Pagi', options: ['Pagi', 'Malam', 'Siang', 'Sore'] },
        { q: 'Saat akan pergi keluar, kita memakai ___ di kaki 👟', a: 'Sepatu', options: ['Sepatu', 'Topi', 'Sarung', 'Kacamata'] },
        { q: 'Pohon mangga itu memberikan kita ___ yang manis 🥭', a: 'Buah', options: ['Buah', 'Mobil', 'Kertas', 'Susu'] },
        { q: 'Semua buku pelajaran disimpan di dalam ___ 🎒', a: 'Tas', options: ['Tas', 'Lampu', 'Pintu', 'Jendela'] },
        { q: 'Pada malam hari, bulan terlihat ___ terang 🌙', a: 'Bersinar', options: ['Bersinar', 'Gelap', 'Tidur', 'Menangis'] },
        { q: 'Agar tidak sakit, gigi harus dibersihkan dengan ___ 🦷', a: 'Sikat', options: ['Sikat', 'Piring', 'Sisir', 'Bantal'] },
        { q: 'Mobil merah itu melaju cepat di atas ___ 🛣️', a: 'Jalan', options: ['Jalan', 'Awan', 'Pohon', 'Air'] }
    ];

    let currentRound = 1, score = 0, wrongAttempts = 0, currentTarget = null, lockBoard = false;
    let timerInterval = null, timeLeft = 15, shuffledSentences = [];

    function switchPhaseToGame() {
        try { if (typeof playSound === 'function') playSound('snd-pop'); } catch(e){}
        document.getElementById('learning-phase').classList.add('hidden');
        document.getElementById('game-phase').classList.remove('hidden');

        shuffledSentences = [...sentencePool].sort(() => 0.5 - Math.random()).slice(0, 10);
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
        timerBox.className = "bg-white px-4 py-1.5 rounded-full border-2 border-fuchsia-300 shadow-inner text-gray-800 transition-colors duration-300 flex items-center gap-1.5";

        timerInterval = setInterval(() => {
            timeLeft--;
            timerVal.innerText = timeLeft;
            if(timeLeft <= 5) {
                timerBox.classList.add('bg-red-100', 'text-red-600', 'border-red-400', 'animate-pulse');
            }
            if(timeLeft <= 0) { handleTimeOut(); }
        }, 1000);

        currentTarget = shuffledSentences[currentRound - 1];
        document.getElementById('blank-sentence-box').innerText = currentTarget.q;

        const container = document.getElementById('choices-container'); container.innerHTML = '';
        let currentOptions = [...currentTarget.options].sort(() => 0.5 - Math.random());
        
        currentOptions.forEach(val => {
            const btn = document.createElement('button');
            btn.className = "w-full btn-kids-blue font-black text-xl py-5 rounded-2xl bg-white text-gray-700 border-b-8 border-fuchsia-200 shadow-sm sentence-choice-btn hover:bg-fuchsia-50 hover:border-fuchsia-300 hover:-translate-y-1 active:translate-y-1 active:border-b-0 transition-all";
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
        
        document.getElementById('game-feedback').innerHTML = `<span class="text-red-500 font-bold">⏰ Waktu Habis! Jawabannya: <b class="text-2xl text-fuchsia-600">${currentTarget.a}</b></span>`;
        
        document.querySelectorAll('.sentence-choice-btn').forEach(btn => {
            if(btn.innerText === currentTarget.a) btn.classList.add('bg-green-100', 'border-green-400', 'text-green-700');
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

            document.getElementById('blank-sentence-box').innerHTML = currentTarget.q.replace('___', `<span class="text-green-500 underline decoration-wavy">${currentTarget.a}</span>`);
            
            element.classList.replace('border-fuchsia-200', 'border-green-400');
            element.classList.add('bg-green-100', 'text-green-700');
            
            feedbackEl.innerHTML = '<span class="text-green-500 animate-bounce font-black">🎉 SANGAT HEBAT! BENAR! ⭐</span>';
            score += 10; document.getElementById('score-val').innerText = score;
            setTimeout(() => { currentRound++; initRound(); }, 2000);
        } else {
            wrongAttempts++; element.classList.add('opacity-30', 'pointer-events-none');
            try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e){}
            
            if(wrongAttempts >= 2) {
                lockBoard = true;
                clearInterval(timerInterval);
                feedbackEl.innerHTML = `<span class="text-red-500 font-bold">🤔 Jawaban benar: <b class="text-2xl text-fuchsia-600">${currentTarget.a}</b></span>`;

                document.getElementById('blank-sentence-box').innerHTML = currentTarget.q.replace('___', `<span class="text-red-500 underline decoration-wavy">${currentTarget.a}</span>`);

                document.querySelectorAll('.sentence-choice-btn').forEach(btn => {
                    if(btn.innerText === currentTarget.a) btn.classList.add('bg-green-100', 'border-green-400', 'text-green-700');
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
            body: JSON.stringify({ game_type: 'sentence-blank', points: score })
        }).then(() => {
            Swal.fire({ 
                title: '🎉 Luar Biasa!', 
                text: `Kamu berhasil melengkapi kalimat dengan skor ${score} ⭐!`, 
                icon: 'success',
                confirmButtonColor: '#C026D3'
            });
        });
    }
</script>
@endpush