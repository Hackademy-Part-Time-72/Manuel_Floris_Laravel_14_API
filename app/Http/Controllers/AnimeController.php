<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class AnimeController extends Controller
{
    public function index()
    {
        $response = Http::withoutVerifying()
            ->get('https://api.jikan.moe/v4/genres/anime')
            ->json();
        $genres = $response['data'] ?? [];

        return view('anime.index', compact('genres'));
    }

    public function byGenre($genre_id)
    {
        $response = Http::withoutVerifying()
            ->get("https://api.jikan.moe/v4/anime?genres={$genre_id}")
            ->json();
        $animes = $response['data'] ?? [];

        $genresResponse = Http::withoutVerifying()
            ->get("https://api.jikan.moe/v4/anime?genres={$genre_id}")
            ->json();
        $genres = $genresResponse['data'] ?? [];
        $genreName = collect($genres)->firstWhere('mal_id', (int) $genre_id)['name'] ?? 'Genere';

        return view('anime.genre', compact('animes', 'genreName', 'genre_id'));
    }

    public function show($anime_id)
    {
        $response = Http::withoutVerifying()
            ->get("https://api.jikan.moe/v4/anime/{$anime_id}")
            ->json();
        $anime = $response['data'] ?? null;

        return view('anime.show', compact('anime'));
    }
}
