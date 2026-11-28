<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arista - Daftar Akun Baru 🌟</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: linear-gradient(135deg, #E0F7FA 0%, #E1BEE7 100%);
            font-family: 'Comic Sans MS', 'Chalkboard SE', 'Fredoka One', sans-serif;
            user-select: none;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="bg-white/90 border-8 border-white rounded-[2.5rem] shadow-2xl p-8 max-w-md w-full text-center transform hover:scale-[1.02] transition-transform duration-300">
        <div class="text-6xl mb-2 animate-bounce">🎒✨🎒</div>
        <h1 class="text-4xl font-black text-cyan-600 tracking-wider mb-1 drop-shadow-sm">BUAT AKUN</h1>
        <p class="text-violet-700 font-bold mb-6">Yuk mendaftar untuk mulai berpetualang!</p>

        @if ($errors->any())
            <div class="mb-4 bg-red-100 border-2 border-red-300 text-red-600 font-bold p-3 rounded-xl text-sm text-left">
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4 text-left">
            @csrf

            <div>
                <label class="block text-gray-700 font-black mb-1 ml-1">👤 Nama Anak / Guru:</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus class="w-full px-4 py-3 rounded-2xl border-4 border-cyan-200 focus:border-cyan-400 focus:outline-none font-bold text-gray-700 shadow-inner">
            </div>

            <div>
                <label class="block text-gray-700 font-black mb-1 ml-1">📧 Alamat Email:</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-3 rounded-2xl border-4 border-cyan-200 focus:border-cyan-400 focus:outline-none font-bold text-gray-700 shadow-inner">
            </div>

            <div>
                <label class="block text-gray-700 font-black mb-1 ml-1">🔑 Kata Sandi (Password):</label>
                <input type="password" name="password" required class="w-full px-4 py-3 rounded-2xl border-4 border-cyan-200 focus:border-cyan-400 focus:outline-none font-bold text-gray-700 shadow-inner">
            </div>

            <div>
                <label class="block text-gray-700 font-black mb-1 ml-1">🔄 Ulangi Kata Sandi:</label>
                <input type="password" name="password_confirmation" required class="w-full px-4 py-3 rounded-2xl border-4 border-cyan-200 focus:border-cyan-400 focus:outline-none font-bold text-gray-700 shadow-inner">
            </div>

            <button type="submit" class="w-full bg-[#4FC3F7] hover:bg-[#29B6F6] text-white font-black text-xl py-4 rounded-2xl border-b-8 border-[#0288D1] active:border-b-2 active:translate-y-1 transition-all shadow-md text-center block">
                Daftar Sekarang! 🚀
                </button>
        </form>

        <div class="mt-6 pt-4 border-t-4 border-dashed border-cyan-100">
            <p class="text-gray-500 font-bold">Sudah punya akun petualang?</p>
            <a href="{{ route('login') }}" class="inline-block mt-2 text-violet-600 hover:text-violet-800 font-black text-xl underline tracking-wide">
                Masuk Di Sini! 🔑
            </a>
        </div>
    </div>
</body>
</html>