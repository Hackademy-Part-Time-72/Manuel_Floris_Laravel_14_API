<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimeController;

// Lista categorie anime
Route::get('/anime', [AnimeController::class, 'index'])->name('anime.index');

// Lista anime per genere
Route::get('/anime/genre/{genre_id}', [AnimeController::class, 'byGenre'])->name('anime.genre');

// Dettaglio anime
Route::get('/anime/{anime_id}', [AnimeController::class, 'show'])->name('anime.show');
