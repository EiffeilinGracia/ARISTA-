@extends('layouts.kids')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="text-center mb-12">
        <h1 class="text-5xl font-black text-violet-800 drop-shadow-md">Papan Juara Hebat 🏆</h1>
        <p class="text-lg font-bold text-gray-500 mt-2">Siapa pahlawan bintang kita hari ini? 🌟</p>
    </div>

    <div class="flex justify-center items-end gap-6 mb-16">
        @foreach($highScores->take(3) as $index => $score)
            @php 
                $order = [1 => 2, 2 => 1, 3 => 3]; // Logika posisi 2-1-3
                $pos = $order[$index + 1];
            @endphp
            <div class="flex flex-col items-center group transform hover:-translate-y-3 transition-all duration-300">
                <div class="text-6xl mb-2">{{ $index == 0 ? '👑' : ($index == 1 ? '🥈' : '🥉') }}</div>
                <div class="w-24 h-24 bg-white rounded-full border-4 border-white shadow-xl flex items-center justify-center text-4xl mb-[-20px] z-10">
                    {{ $index == 0 ? '😎' : ($index == 1 ? '👦' : '👧') }}
                </div>
                <div class="bg-gradient-to-b from-white to-violet-50 rounded-[2rem] p-6 pt-8 w-32 text-center shadow-lg border-4 border-white">
                    <p class="font-black text-violet-900 truncate">{{ $score->user->name }}</p>
                    <p class="font-black text-amber-500 mt-1">⭐ {{ $score->total_points }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection