@extends('layouts.kids')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 relative">

    <div class="text-center mb-10">
        <h1 class="text-5xl font-black text-violet-800 drop-shadow-sm">
            Rapor Petualang 🌟
        </h1>
        <p class="text-lg text-cyan-700 font-bold mt-2">
            Wah, hebat sekali {{ Auth::user()->name }}!
        </p>
    </div>

    <div class="grid grid-cols-2 gap-4 mb-10">
        <div class="bg-gradient-to-br from-amber-100 to-yellow-200 p-6 rounded-[2rem] border-4 border-white shadow-lg text-center">
            <p class="text-sm font-bold text-amber-800">
                Total Bintang
            </p>
            <p class="text-4xl font-black text-amber-900">
                {{ number_format($totalStars) }} ⭐
            </p>
        </div>

        <div class="bg-gradient-to-br from-sky-100 to-blue-200 p-6 rounded-[2rem] border-4 border-white shadow-lg text-center">
            <p class="text-sm font-bold text-blue-800">
                Modul Selesai
            </p>
            <p class="text-4xl font-black text-blue-900">
                {{ $totalGames }} 🎯
            </p>
        </div>
    </div>

    <div class="bg-white/90 backdrop-blur-md rounded-[2.5rem] border-4 border-white p-6 shadow-xl mb-10">
        <h2 class="text-2xl font-black text-violet-700 mb-6 text-center">
            📜 Riwayat Petualangan
        </h2>

        <div class="space-y-4">
            @forelse($scores as $score)
                <div class="flex items-center justify-between p-4 bg-violet-50 rounded-full border-2 border-violet-100 hover:border-violet-300 transition-all">

                    <div class="flex items-center gap-3">
                        <div class="bg-white p-3 rounded-full shadow-sm text-lg">
                            🎮
                        </div>

                        <div>
                            <p class="font-black text-violet-800 text-lg">
                                {{ $allGames[$score->game_type] ?? 'Modul: '.$score->game_type }}
                            </p>

                            <p class="text-xs font-bold text-gray-400">
                                {{ $score->created_at->format('d M Y, H:i') }}
                            </p>
                        </div>
                    </div>

                    <div class="bg-white px-4 py-1 rounded-full font-black text-amber-500 border-2 border-amber-100">
                        +{{ $score->points }} ⭐
                    </div>

                </div>
            @empty
                <p class="text-center font-bold text-gray-400 py-6">
                    Belum ada petualangan. Ayo main! 🚀
                </p>
            @endforelse
        </div>
    </div>

</div>
@endsection

