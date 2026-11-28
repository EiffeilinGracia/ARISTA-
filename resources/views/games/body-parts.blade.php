@extends('layouts.kids')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">

    <div id="learning-phase" class="kids-card p-8 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl transition-all">
        <div class="text-6xl animate-bounce mb-4">💪✨</div>
        <h1 class="text-4xl font-black text-rose-500 mb-2">Papan Pintar Tubuh Kita</h1>
        <p class="text-lg font-bold text-gray-500 mb-8">Yuk lihat dan hafalkan fungsinya sebelum kuis dimulai ya!</p>
        
        <div id="info-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5 mb-10">
        </div>
        
        <button onclick="startQuiz()" class="btn-kids-blue text-2xl font-black px-12 py-5 bg-rose-500 border-rose-600 shadow-rose-700 animate-pulse hover:scale-105 transition-all">Aku Sudah Hafal! Mulai Kuis 🚀</button>
    </div>

    <div id="game-phase" class="kids-card p-8 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl hidden relative">
        <div class="flex justify-between items-center mb-6 bg-rose-100 px-6 py-3 rounded-2xl border-2 border-rose-200 text-rose-700 font-black text-xl shadow-sm">
            <div>Skor: <span id="score-val">0</span> ⭐</div>
            <div id="timer-box" class="bg-white px-4 py-1.5 rounded-full border-2 border-rose-300 shadow-inner">
                ⏱️ <span id="timer-val">15</span> d
            </div>
            <div class="text-gray-600">Soal: <span id="question-idx">1</span>/10</div>
        </div>
        
        <h2 id="question-text" class="text-2xl font-black text-gray-700 mb-8 px-4">...</h2>
        <div class="grid grid-cols-2 gap-4" id="choices-container"></div>
        
        <div id="game-feedback" class="mt-8 p-5 rounded-2xl hidden border-4 border-dashed border-rose-200 bg-rose-50">
            <div id="status-text" class="text-3xl font-black mb-2"></div>
            <div id="explanation-text" class="text-lg font-bold text-gray-600 italic"></div>
        </div>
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
    const bodyData = [
        { e: '👀', n: 'Mata', f: 'Melihat Dunia', q: 'Anggota tubuh manakah yang digunakan untuk MELIHAT papan tulis kelas?', a: 'Mata', options: ['Mata', 'Telinga', 'Tangan', 'Hidung'], info: 'Mata menangkap cahaya agar kita bisa melihat warna dan bentuk.' },
        { e: '👂', n: 'Telinga', f: 'Mendengar Suara', q: 'Anggota tubuh manakah yang digunakan untuk MENDENGAR lagu ceria?', a: 'Telinga', options: ['Telinga', 'Mata', 'Mulut', 'Kaki'], info: 'Telinga menangkap getaran suara di udara agar kita bisa mendengar.' },
        { e: '👃', n: 'Hidung', f: 'Mencium Wangi', q: 'Anggota tubuh manakah yang digunakan untuk MENCIUM bau harum bunga?', a: 'Hidung', options: ['Hidung', 'Lidah', 'Tangan', 'Telinga'], info: 'Hidung berfungsi menghirup udara dan mengenali berbagai bau.' },
        { e: '🏃', n: 'Kaki', f: 'Berjalan & Lari', q: 'Anggota tubuh manakah yang digunakan untuk BERJALAN dan BERLARI?', a: 'Kaki', options: ['Kaki', 'Tangan', 'Mata', 'Perut'], info: 'Kaki menopang tubuh sebagai alat gerak utama.' },
        { e: '🖐️', n: 'Tangan', f: 'Memegang Objek', q: 'Anggota tubuh manakah yang digunakan untuk MEMEGANG mainan?', a: 'Tangan', options: ['Tangan', 'Kaki', 'Telinga', 'Hidung'], info: 'Tangan memiliki jari-jari yang fleksibel untuk memegang benda.' },
        { e: '👅', n: 'Lidah', f: 'Merasakan Rasa', q: 'Panca indra di dalam mulut untuk MERASAKAN rasa manis es krim?', a: 'Lidah', options: ['Lidah', 'Gigi', 'Bibir', 'Pipi'], info: 'Lidah punya bintil perasa untuk rasa manis, asin, asam, dan pahit.' },
        { e: '🦷', n: 'Gigi', f: 'Mengunyah Makanan', q: 'Anggota tubuh keras di dalam mulut untuk MENGUNYAH makanan?', a: 'Gigi', options: ['Gigi', 'Lidah', 'Bibir', 'Tenggorokan'], info: 'Gigi menghancurkan makanan agar mudah ditelan dan dicerna.' },
        { e: '🫀', n: 'Jantung', f: 'Memompa Darah', q: 'Bagian di dalam dada yang berdetak "dug-dug" saat kita berlari?', a: 'Jantung', options: ['Jantung', 'Perut', 'Lambung', 'Mata'], info: 'Jantung bertugas memompa darah ke seluruh tubuh.' },
        { e: '🧑‍🦱', n: 'Kepala', f: 'Bagian Atas', q: 'Bagian tubuh paling atas yang ditumbuhi oleh rambut?', a: 'Kepala', options: ['Kepala', 'Dada', 'Pundak', 'Tangan'], info: 'Kepala melindungi otak kita yang sangat penting.' },
        { e: '👍', n: 'Jempol', f: 'Jari Gemuk', q: 'Bagian jari tangan yang paling GEMUK dan pendek disebut?', a: 'Jempol', options: ['Jempol', 'Kelingking', 'Telunjuk', 'Jari Tengah'], info: 'Jempol sangat membantu kita untuk menjepit benda dengan kuat.' }
    ];
    
    let currentRound = 1, score = 0, wrongAttempts = 0, currentTarget = null, lockBoard = false, timerInterval = null, timeLeft = 15;
    let shuffledBody = [];

    document.addEventListener('DOMContentLoaded', () => {
        const grid = document.getElementById('info-grid');
        const colors = ['bg-blue-100', 'bg-yellow-100', 'bg-green-100', 'bg-red-100', 'bg-purple-100', 'bg-orange-100', 'bg-pink-100', 'bg-rose-100', 'bg-teal-100', 'bg-cyan-100'];
        bodyData.forEach((item, index) => {
            grid.innerHTML += `
                <div class="flex flex-col items-center justify-center p-4 rounded-3xl border-4 border-white shadow-lg ${colors[index % colors.length]} hover:scale-105 hover:rotate-2 transition-transform cursor-pointer">
                    <div class="text-5xl mb-2">${item.e}</div>
                    <b class="text-lg text-gray-800">${item.n}</b>
                    <p class="text-xs font-bold text-gray-500 mt-1 bg-white/60 px-2 py-1 rounded-full">${item.f}</p>
                </div>`;
        });
    });

    function startQuiz() {
        try { if (typeof playSound === 'function') playSound('snd-pop'); } catch(e){}
        document.getElementById('learning-phase').classList.add('hidden');
        document.getElementById('game-phase').classList.remove('hidden');
        shuffledBody = [...bodyData].sort(() => 0.5 - Math.random()).slice(0, 10);
        initRound();
    }

    function initRound() {
        if(currentRound > 10) { endGame(); return; }
        lockBoard = false; wrongAttempts = 0;
        document.getElementById('game-feedback').classList.add('hidden');
        
        clearInterval(timerInterval);
        timeLeft = 15;
        const timerVal = document.getElementById('timer-val');
        const timerBox = document.getElementById('timer-box');
        timerVal.innerText = timeLeft;
        timerBox.className = "bg-white px-4 py-1.5 rounded-full border-2 border-rose-300 shadow-inner text-white-800";
        
        timerInterval = setInterval(() => {
            timeLeft--;
            timerVal.innerText = timeLeft;
            if(timeLeft <= 5) {
                timerBox.classList.add('bg-red-100', 'text-red-600', 'animate-pulse');
            }
            if(timeLeft <= 0) { clearInterval(timerInterval); handleTimeOut(); }
        }, 1000);

        currentTarget = shuffledBody[currentRound - 1];
        document.getElementById('question-idx').innerText = currentRound;
        document.getElementById('question-text').innerText = currentTarget.q;

        const container = document.getElementById('choices-container'); container.innerHTML = '';
        [...currentTarget.options].sort(() => 0.5 - Math.random()).forEach(val => {
            const btn = document.createElement('button');
            btn.className = "w-full font-black py-5 rounded-2xl text-xl bg-white border-4 border-rose-100 text-gray-700 shadow-sm transition-all hover:bg-rose-50 hover:border-rose-300 hover:scale-[1.02] active:scale-95";
            btn.innerText = val;
            btn.addEventListener('click', () => checkAnswer(val, btn));
            container.appendChild(btn);
        });
    }

    function checkAnswer(val, element) {
        if(lockBoard) return;
        const feedbackEl = document.getElementById('game-feedback');
        
        feedbackEl.classList.remove('hidden');
        if(val === currentTarget.a) {
            lockBoard = true; clearInterval(timerInterval);
            try { if (typeof playSound === 'function') playSound('snd-correct'); } catch(e){}
            element.classList.replace('border-rose-100', 'border-green-500');
            element.classList.add('bg-green-100', 'text-green-700');
            
            document.getElementById('status-text').innerHTML = '<span class="text-green-500">🎉 HEBAT! BENAR!</span>';
            document.getElementById('explanation-text').innerText = currentTarget.info;
            score += 10; document.getElementById('score-val').innerText = score;
            setTimeout(() => { currentRound++; initRound(); }, 2500);
        } else {
            wrongAttempts++;
            try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e){}
            if(wrongAttempts >= 2) {
                lockBoard = true; clearInterval(timerInterval);
                document.getElementById('status-text').innerHTML = `<span class="text-red-500">❌ SALAH! Jawaban: ${currentTarget.a}</span>`;
                document.getElementById('explanation-text').innerText = currentTarget.info;
                setTimeout(() => { currentRound++; initRound(); }, 2500);
            } else {
                element.classList.add('opacity-30', 'pointer-events-none');
                document.getElementById('status-text').innerHTML = '<span class="text-orange-500">❌ Oups! Coba lagi (Sisa 1x)</span>';
                document.getElementById('explanation-text').innerText = "";
            }
        }
    }

    function handleTimeOut() {
        lockBoard = true;
        try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e){}
        document.getElementById('game-feedback').classList.remove('hidden');
        document.getElementById('status-text').innerHTML = '<span class="text-red-500">⏰ WAKTU HABIS!</span>';
        document.getElementById('explanation-text').innerText = `Jawaban yang benar adalah: ${currentTarget.a}. ${currentTarget.info}`;
        setTimeout(() => { currentRound++; initRound(); }, 3000);
    }

    function endGame() {
        clearInterval(timerInterval);
        try { if (typeof playSound === 'function') playSound('snd-win'); } catch(e){}
        document.getElementById('back-arrow-menu').classList.remove('hidden');
        
        fetch("{{ route('game.save-score') }}", {
            method: "POST",
            headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
            body: JSON.stringify({ game_type: 'body-parts', points: score })
        }).then(() => {
            Swal.fire({ title: 'Selesai!', text: `Luar biasa! Skor Akhir Kamu: ${score} ⭐`, icon: 'success', confirmButtonColor: '#F43F5E' });
        });
    }
</script>
@endpush