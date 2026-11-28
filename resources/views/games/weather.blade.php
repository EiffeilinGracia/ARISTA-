@extends('layouts.kids')

@section('content')
<div class="max-w-4xl mx-auto">

    <div id="learning-phase" class="kids-card p-6 text-center bg-white/95 rounded-[3rem] border-4 border-white shadow-2xl">
        <div class="text-6xl animate-bounce inline-block mb-2">🌤️🌈</div>
        <h1 class="text-4xl font-black text-sky-600 mb-2">Stasiun Pengamat Cuaca</h1>
        <p class="text-md font-bold text-gray-500 mb-6">Yuk amati ragam kondisi cuaca serta perlengkapan yang kita butuhkan! 🌍</p>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 p-4 bg-sky-50 rounded-2xl border-2 border-dashed border-sky-200 max-h-[380px] overflow-y-auto shadow-inner text-center font-bold text-gray-700">
            <div class="bg-white p-3 rounded-2xl border-2 border-white"><span class="text-3xl">☀️</span><br><span class="text-sm">Cerah / Panas</span><p class="text-xs text-gray-400 font-normal mt-1">Makan Es Krim 🍦</p></div>
            <div class="bg-white p-3 rounded-2xl border-2 border-white"><span class="text-3xl">🌧️</span><br><span class="text-sm">Cuaca Hujan</span><p class="text-xs text-gray-400 font-normal mt-1">Pakai Payung ☂️</p></div>
            <div class="bg-white p-3 rounded-2xl border-2 border-white"><span class="text-3xl">☁️</span><br><span class="text-sm">Mendung</span><p class="text-xs text-gray-400 font-normal mt-1">Awan Gelap</p></div>
            <div class="bg-white p-3 rounded-2xl border-2 border-white"><span class="text-3xl">⚡</span><br><span class="text-sm">Badai Petir</span><p class="text-xs text-gray-400 font-normal mt-1">Suara Menggelegar</p></div>
            <div class="bg-white p-3 rounded-2xl border-2 border-white"><span class="text-3xl">💨</span><br><span class="text-sm">Angin Kencang</span><p class="text-xs text-gray-400 font-normal mt-1">Daun Terbang</p></div>
            <div class="bg-white p-3 rounded-2xl border-2 border-white"><span class="text-3xl">🌫️</span><br><span class="text-sm">Kabut Tebal</span><p class="text-xs text-gray-400 font-normal mt-1">Uap Putih</p></div>
            <div class="bg-white p-3 rounded-2xl border-2 border-white"><span class="text-3xl">❄️</span><br><span class="text-sm">Salju Dingin</span><p class="text-xs text-gray-400 font-normal mt-1">Butiran Es Lembut</p></div>
            <div class="bg-white p-3 rounded-2xl border-2 border-white"><span class="text-3xl">🌈</span><br><span class="text-sm">Pelangi Indah</span><p class="text-xs text-gray-400 font-normal mt-1">Garis Warna-Warni</p></div>
            <div class="bg-white p-3 rounded-2xl border-2 border-white"><span class="text-3xl">🌊</span><br><span class="text-sm">Banjir Luapan</span><p class="text-xs text-gray-400 font-normal mt-1">Akibat Hujan Deras</p></div>
            <div class="bg-white p-3 rounded-2xl border-2 border-white"><span class="text-3xl">🏜️</span><br><span class="text-sm">Kekeringan</span><p class="text-xs text-gray-400 font-normal mt-1">Lama Tidak Hujan</p></div>
            <div class="bg-white p-3 rounded-2xl border-2 border-white"><span class="text-3xl">🌀</span><br><span class="text-sm">Kipas & AC</span><p class="text-xs text-gray-400 font-normal mt-1">Pengusir Gerah</p></div>
            <div class="bg-white p-3 rounded-2xl border-2 border-white"><span class="text-3xl">🧥</span><br><span class="text-sm">Jaket Tebal</span><p class="text-xs text-gray-400 font-normal mt-1">Penghangat Dingin</p></div>
        </div>
        
        <button onclick="switchPhaseToGame()" class="btn-kids-violet mt-8 text-xl font-black px-12 py-4 bg-sky-500 border-sky-600 shadow-shadow animate-pulse">Aku Siap Jadi Pengamat! 🚀</button>
    </div>

    <div id="game-phase" class="kids-card p-6 text-center bg-white/90 rounded-[3rem] border-4 border-white shadow-2xl hidden relative">
        <div class="flex justify-between items-center mb-6 bg-sky-100 px-6 py-3 rounded-2xl border-2 border-sky-300 text-sky-700 font-black text-xl shadow-sm">
            <div>Skor: <span id="score-val">0</span> ⭐</div>
            <!-- KAPSUL TIMER 15 DETIK -->
            <div id="timer-box" class="bg-white px-4 py-1.5 rounded-full border-2 border-sky-300 shadow-inner text-gray-800 transition-colors duration-300">
                ⏱️ <span id="timer-val">15</span> d
            </div>
            <div class="text-gray-600">Soal: <span id="question-idx">1</span>/10</div>
        </div>
        <h2 id="question-text" class="text-2xl font-black text-gray-700 mb-8">Kondisi cuaca apakah ini?</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" id="choices-container"></div>
        <div id="game-feedback" class="h-16 text-2xl font-black text-center mt-4 flex justify-center items-center"></div>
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
    const weatherPool = [
        { q: 'Bagaimanakah kondisi cuaca saat langit menumpahkan rintik air sehingga kita butuh memakai payung? 🌧️', a: 'Hujan', options: ['Hujan', 'Cerah', 'Berangin', 'Salju'] },
        { q: 'Saat matahari bersinar sangat terik dan udara terasa hangat hangat cocok main ke pantai, itu cuaca... ☀️', a: 'Cerah', options: ['Cerah', 'Mendung', 'Petir', 'Hujan'] },
        { q: 'Saat langit gelap tertutup kumpulan awan abu-abu tebal menandakan akan segera turun hujan, itu cuaca... ☁️', a: 'Mendung', options: ['Mendung', 'Cerah', 'Berangin', 'Panas'] },
        { q: 'Saat ada kilatan cahaya perak menggelegar keras "DUUUM!" di awan, itu cuaca... ⚡', a: 'Badai Petir', options: ['Badai Petir', 'Cerah', 'Cerah Berawan', 'Salju'] },
        { q: 'Cuaca apa yang membuat dedaunan beterbangan karena ditiup angin kencang? 💨', a: 'Berangin', options: ['Berangin', 'Hujan', 'Panas Menyengat', 'Mendung'] },
        { q: 'Pakaian hangat apa yang paling cocok kita gunakan saat cuaca sedang Hujan Dingin? 🧥', a: 'Jaket Tebal', options: ['Jaket Tebal', 'Baju Singlet', 'Kaos Tipis', 'Celana Pendek'] },
        { q: 'Makanan segar dingin apa yang enak disantap saat cuaca matahari sedang sangat Terik Menyengat? 🍦', a: 'Es Krim', options: ['Es Krim', 'Sup Hangat', 'Bakso Pedas', 'Bubur Panas'] },
        { q: 'Setelah hujan deras reda, terkadang muncul lengkungan garis warna-warni indah di langit disebut... 🌈', a: 'Pelangi', options: ['Pelangi', 'Awan', 'Petir', 'Bintang'] },
        { q: 'Aksesori pelindung mata apa yang sering dipakai saat cuaca cerah terik di pantai? 🕶️', a: 'Kacamata Hitam', options: ['Kacamata Hitam', 'Payung', 'Senter', 'Topi Rajut'] },
        { q: 'Di daerah pegunungan tinggi yang dingin, air hujan membeku menjadi butiran es putih disebut... ❄️', a: 'Salju', options: ['Salju', 'Hujan Deras', 'Kemarau', 'Berangin'] },
        { q: 'Kondisi uap putih tebal di pagi hari yang membuat jalanan di pegunungan tidak kelihatan disebut... 🌫️', a: 'Kabut', options: ['Kabut', 'Hujan', 'Awan', 'Pelangi'] },
        { q: 'Dua benda apa yang wajib kita bawa agar tidak kebasahan saat cuaca sedang Hujan? ☂️🧥', a: 'Payung & Jas Hujan', options: ['Payung & Jas Hujan', 'Topi & Kacamata', 'Jaket & Selimut', 'Sepatu & Kaos'] },
        { q: 'Bencana alam air meluap ke jalanan akibat cuaca hujan deras berhari-hari dinamakan... 🌊', a: 'Banjir', options: ['Banjir', 'Gempa', 'Kekeringan', 'Longsor'] },
        { q: 'Alat elektronik penyejuk apa yang kita nyalakan di kamar saat cuaca panas gerah menyengat? 🌀', a: 'Kipas Angin / AC', options: ['Kipas Angin / AC', 'Lampu', 'Televisi', 'Setrika'] },
        { q: 'Bencana tanah pecah-retak akibat cuaca panas ekstrem tidak hujan berbulan-bulan disebut... 🏜️', a: 'Kekeringan', options: ['Kekeringan', 'Banjir', 'Badai Salju', 'Pelangi'] }
    ];
    
    let currentRound = 1, score = 0, wrongAttempts = 0, currentTarget = null, lockBoard = false;
    let timerInterval = null, timeLeft = 15;
    let shuffledWeather = [];

    function switchPhaseToGame() {
        try { if (typeof playSound === 'function') playSound('snd-pop'); } catch(e){}
        document.getElementById('learning-phase').classList.add('hidden');
        document.getElementById('game-phase').classList.remove('hidden');
        shuffledWeather = [...weatherPool].sort(() => 0.5 - Math.random()).slice(0, 10);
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
        timerBox.className = "bg-white px-4 py-1.5 rounded-full border-2 border-sky-300 shadow-inner text-gray-800 transition-colors duration-300";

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

        currentTarget = shuffledWeather[currentRound - 1];
        document.getElementById('question-text').innerText = currentTarget.q;

        const container = document.getElementById('choices-container'); container.innerHTML = '';
        let currentOptions = [...currentTarget.options];
        currentOptions.sort(() => 0.5 - Math.random());
        
        currentOptions.forEach(val => {
            const btn = document.createElement('button');
            btn.className = "w-full btn-kids-blue font-black py-4 rounded-xl text-lg bg-white text-gray-700 border border-sky-200 shadow-sm weather-choice-btn transition-all";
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
        feedbackEl.innerHTML = `<span class="text-red-500 font-bold">⏰ Waktu Habis! Jawaban: <b class="text-2xl text-sky-600">${currentTarget.a}</b></span>`;
        
        document.querySelectorAll('.weather-choice-btn').forEach(btn => {
            if(btn.innerText === currentTarget.a) btn.classList.add('bg-green-200', 'border-green-500');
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
            feedbackEl.innerHTML = '<span class="text-green-500 animate-bounce font-black">🎉 PINTAR! JAWABAN BENAR! ⭐</span>';
            score += 10; document.getElementById('score-val').innerText = score;
            setTimeout(() => { currentRound++; initRound(); }, 1500);
        } else {
            wrongAttempts++; element.classList.add('opacity-30', 'pointer-events-none');
            try { if (typeof playSound === 'function') playSound('snd-wrong'); } catch(e){}
            if(wrongAttempts >= 2) {
                lockBoard = true;
                clearInterval(timerInterval); // Hentikan timer jika sudah salah 2x
                feedbackEl.innerHTML = `<span class="text-red-500 font-bold">🤔 Jawaban benar adalah: <b class="text-2xl text-sky-600">${currentTarget.a}</b></span>`;
                document.querySelectorAll('.weather-choice-btn').forEach(btn => {
                    if(btn.innerText === currentTarget.a) btn.classList.add('bg-green-200', 'border-green-500');
                });
                setTimeout(() => { currentRound++; initRound(); }, 2500);
            } else { 
                // Timer tetap berjalan untuk kesempatan ke-2
                feedbackEl.innerHTML = '<span class="text-red-500 font-black">❌ Salah, Coba 1 kali lagi!</span>';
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
            body: JSON.stringify({ game_type: 'weather', points: score })
        }).then(() => {
            Swal.fire({ title: '🎉 Selesai!', text: 'Selamat, Kuis Mengamati Cuaca Selesai!', icon: 'success', confirmButtonColor: '#0EA5E9' });
        });
    }
</script>
@endpush