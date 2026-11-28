<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [GameController::class, 'dashboard'])->name('dashboard');
    Route::get('/scoreboard', [GameController::class, 'scoreboard'])->name('scoreboard');
    Route::post('/game/save-score', [GameController::class, 'saveScore'])->name('game.save-score');

    Route::get('/evaluation', [GameController::class, 'evaluation'])->name('evaluation');

    Route::get('/game/colors', [GameController::class, 'colorsGame'])->name('game.colors');
    Route::get('/game/math', [GameController::class, 'mathGame'])->name('game.math');
    Route::get('/game/alphabet', [GameController::class, 'alphabetGame'])->name('game.alphabet');

    Route::get('/game/shapes', [GameController::class, 'shapesGame'])->name('game.shapes');
    Route::get('/game/missing-numbers', [GameController::class, 'missingNumbersGame'])->name('game.missing-numbers');
    Route::get('/game/objects', [GameController::class, 'objectsGame'])->name('game.objects');
    Route::get('/game/bible', [GameController::class, 'bibleGame'])->name('game.bible');
    Route::get('/game/mandarin-count', [GameController::class, 'mandarinCountGame'])->name('game.mandarin-count');
    Route::get('/game/word-puzzle', [GameController::class, 'wordPuzzleGame'])->name('game.word-puzzle');
    Route::get('/game/body-parts', [GameController::class, 'bodyPartsGame'])->name('game.body-parts');
    Route::get('/game/weather', [GameController::class, 'weatherGame'])->name('game.weather');
    Route::get('/game/sentence-blank', [GameController::class, 'sentenceBlankGame'])->name('game.sentence-blank');
    Route::get('/game/unjumble-sentence', [GameController::class, 'unjumbleSentenceGame'])->name('game.unjumble-sentence');
});

require __DIR__.'/auth.php';