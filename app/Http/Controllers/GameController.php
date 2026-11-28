<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Score;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    // === DASHBOARD & GAME ROUTES ===
    public function dashboard() { return view('dashboard'); }
    public function colorsGame() { return view('games.colors'); }
    public function mathGame() { return view('games.math'); }
    public function alphabetGame() { return view('games.alphabet'); }
    public function shapesGame() { return view('games.shapes'); }
    public function missingNumbersGame() { return view('games.missing-numbers'); }
    public function objectsGame() { return view('games.objects'); }
    public function bibleGame() { return view('games.bible'); }
    public function mandarinCountGame() { return view('games.mandarin-count'); }
    public function wordPuzzleGame() { return view('games.word-puzzle'); }
    public function bodyPartsGame() { return view('games.body-parts'); }
    public function weatherGame() { return view('games.weather'); }
    public function sentenceBlankGame() { return view('games.sentence-blank'); }
    public function unjumbleSentenceGame() { return view('games.unjumble-sentence'); }

    // === GAME LOGIC ===
    public function saveScore(Request $request)
    {
        $request->validate(['game_type' => 'required|string', 'points' => 'required|integer']);
        Score::create(['user_id' => Auth::id(), 'game_type' => $request->game_type, 'points' => $request->points]);
        return response()->json(['status' => 'Success']);
    }

    public function scoreboard()
    {
        $highScores = Score::with('user')->selectRaw('user_id, SUM(points) as total_points')
            ->groupBy('user_id')->orderByDesc('total_points')->take(10)->get();
        return view('scoreboard', compact('highScores'));
    }

    // === EVALUATION / RAPOR ===
    public function evaluation()
    {
        $user = auth()->user();
        
        // 1. Ambil riwayat skor user
        $scores = \App\Models\Score::where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->get();

        // 2. MASTER LIST (Daftar semua game)
        $allGames = [
            'game.colors' => 'Warna 3 Bahasa',
            'game.math' => 'Hitung Buah Ceria',
            'game.alphabet' => 'Alfabet Huruf',
            'game.shapes' => 'Mencari Bentuk',
            'game.missing-numbers' => 'Isi Angka',
            'game.objects' => 'Mengenal Benda',
            'game.bible' => 'Belajar Alkitab',
            'game.mandarin-count' => 'Berhitung Mandarin',
            'game.word-puzzle' => 'Merangkai Kata',
            'game.body-parts' => 'Anggota Tubuh',
            'game.weather' => 'Mengenal Cuaca',
            'game.sentence-blank' => 'Kalimat Rumpang',
            'game.unjumble-sentence' => 'Susun Kalimat'
        ];

        // 3. Filter game yang SUDAH dimainkan
        $playedGameTypes = $scores->pluck('game_type')->unique()->toArray();

        // 4. Filter game yang BELUM dimainkan (Unplayed)
        $unplayedGames = array_filter($allGames, function($key) use ($playedGameTypes) {
            return !in_array($key, $playedGameTypes);
        }, ARRAY_FILTER_USE_KEY);

        $totalStars = $scores->sum('points');
        $totalGames = $scores->count();

        return view('games.evaluation', compact('scores', 'totalStars', 'totalGames', 'unplayedGames', 'allGames'));
    }
}