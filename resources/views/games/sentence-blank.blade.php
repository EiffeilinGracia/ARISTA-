@extends('layouts.kids')

@section('content')
<div class="max-w-4xl mx-auto px-4">
    <div id="learning-phase" class="kids-card p-8 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl">
        <div class="text-6xl animate-bounce mb-4">📝✨</div>
        <h1 class="text-4xl font-black text-fuchsia-600 mb-2">Tantangan Kata Rumpang</h1>
        <p class="text-md font-bold text-gray-500 mb-8">Pilih kata yang paling cocok untuk melengkapi kalimat di bawah ini!</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
            <div class="bg-fuchsia-50 p-6 rounded-3xl border-2 border-fuchsia-200 text-left">
                <h3 class="font-black text-fuchsia-600 mb-2">Cara Main:</h3>
                <ul class="text-gray-600 font-medium space-y-2">
                    <li>✅ Baca kalimat dengan teliti.</li>
                    <li>✅ Cari kata yang hilang (___).</li>
                    <li>✅ Pilih jawaban dalam 15 detik!</li>
                </ul>
            </div>
            <div class="bg-amber-50 p-6 rounded-3xl border-2 border-amber-200 text-left">
                <h3 class="font-black text-amber-600 mb-2">Contoh:</h3>
                <p class="font-bold text-gray-700">"Adik minum <span class="text-fuchsia-600">___</span> 🥛"</p>
                <div class="mt-2 text-green-600 font-black">Jawaban: Susu</div>
            </div>
        </div>
        
        <button onclick="switchPhaseToGame()" class="btn-kids-violet text-xl font-black px-12 py-4 bg-fuchsia-500 border-b-8 border-fuchsia-700 text-white rounded-full hover:scale-105 transition-transform animate-pulse">Mulai Tantangan! 🚀</button>
    </div>

    <div id="game-phase" class="hidden kids-card p-6 text-center bg-white/90 rounded-[3rem] border-4 border-white shadow-2xl relative">
        <div class="flex justify-between items-center mb-6 bg-fuchsia-100 px-6 py-3 rounded-2xl border-2 border-fuchsia-300 text-fuchsia-700 font-black text-xl shadow-sm">
            <div>Skor: <span id="score-val">0</span> ⭐</div>
            <div id="timer-box" class="bg-white px-4 py-1.5 rounded-full border-2 border-fuchsia-300 shadow-inner text-gray-800 transition-colors duration-300 flex items-center gap-1.5">
                ⏱️ <span id="timer-val">15</span> d
            </div>
            <div class="text-gray-600">Soal: <span id="question-idx">1</span>/10</div>
        </div>
        
        <div id="blank-sentence-box" class="text-2xl md:text-3xl font-extrabold text-fuchsia-800 bg-amber-50 py-10 px-8 rounded-3xl border-4 border-dashed border-amber-200 mb-8 shadow-sm">
            ...
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" id="choices-container"></div>
        <div id="game-feedback" class="h-16 text-2xl font-black text-center mt-6 flex justify-center items-center"></div>
    </div>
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
        { q: 'Agar tidak sakit, gigi harus dibersihkan dengan ___ 🦷', a: 'Sikat', options: ['Sikat', 'Piring', 'Sisir', 'Bantal'] },
        { q: 'Mobil merah itu melaju cepat di atas ___ 🛣️', a: 'Jalan', options: ['Jalan', 'Awan', 'Pohon', 'Air'] }
    ];

    let currentRound = 1, score = 0, lockBoard = false, timeLeft = 15, timerInterval, shuffledQuestions = [];

    function switchPhaseToGame() {
        document.getElementById('learning-phase').classList.add('hidden');
        document.getElementById('game-phase').classList.remove('hidden');
        shuffledQuestions = [...sentencePool].sort(() => 0.5 - Math.random()).slice(0, 10);
        initRound();
    }

    function initRound() {
        if(currentRound > 10) { endGame(); return; }
        lockBoard = false;
        document.getElementById('question-idx').innerText = currentRound;
        document.getElementById('game-feedback').innerText = '';

        clearInterval(timerInterval);
        timeLeft = 15;
        const timerVal = document.getElementById('timer-val');
        const timerBox = document.getElementById('timer-box');
        timerVal.innerText = timeLeft;
        timerBox.className = "bg-white px-4 py-1.5 rounded-full border-2 border-fuchsia-300 text-gray-800 flex items-center gap-1.5";

        timerInterval = setInterval(() => {
            timeLeft--;
            timerVal.innerText = timeLeft;
            if(timeLeft <= 5) timerBox.classList.add('bg-red-100', 'text-red-600');
            if(timeLeft <= 0) handleTimeOut();
        }, 1000);

        let currentTarget = shuffledQuestions[currentRound - 1];
        document.getElementById('blank-sentence-box').innerText = currentTarget.q;

        const container = document.getElementById('choices-container'); container.innerHTML = '';
        [...currentTarget.options].sort(() => 0.5 - Math.random()).forEach(val => {
            const btn = document.createElement('button');
            btn.className = "w-full font-black text-xl py-5 rounded-2xl bg-white border-b-8 border-fuchsia-200 hover:bg-fuchsia-50 transition-all active:scale-95";
            btn.innerText = val;
            btn.onclick = () => checkAnswer(val, btn, currentTarget.a);
            container.appendChild(btn);
        });
    }

    function handleTimeOut() {
        if(lockBoard) return;
        lockBoard = true;
        clearInterval(timerInterval);
        document.getElementById('game-feedback').innerHTML = `<span class="text-red-500">⏰ Waktu Habis! Jawabannya: <b>${shuffledQuestions[currentRound-1].a}</b></span>`;
        setTimeout(() => { currentRound++; initRound(); }, 2000);
    }

    function checkAnswer(val, btn, correct) {
        if(lockBoard) return;
        lockBoard = true;
        clearInterval(timerInterval);
        
        if(val === correct) {
            score += 10;
            document.getElementById('score-val').innerText = score;
            btn.classList.add('bg-green-200', 'border-green-500');
            document.getElementById('game-feedback').innerHTML = '<span class="text-green-500">🎉 Benar!</span>';
        } else {
            btn.classList.add('bg-red-200', 'border-red-500');
            document.getElementById('game-feedback').innerHTML = `<span class="text-red-500">❌ Salah! Jawabannya: ${correct}</span>`;
        }
        setTimeout(() => { currentRound++; initRound(); }, 2000);
    }

    function endGame() {
        clearInterval(timerInterval);
        fetch("{{ route('game.save-score') }}", {
            method: "POST",
            headers: { 
                "Content-Type": "application/json", 
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content') 
            },
            body: JSON.stringify({ game_type: 'sentence-blank', points: score })
        }).then(() => {
            Swal.fire({ title: 'Selesai!', text: `Skormu: ${score}`, icon: 'success' });
        });
    }
</script>
@endpush