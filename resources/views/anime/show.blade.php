<x-layout :title="$anime['title']">

    <a href="javascript:history.back()" class="back-link">← Torna indietro</a>

    <div class="anime-detail">

        <img src="{{ $anime['images']['jpg']['large_image_url'] }}" alt="{{ $anime['title'] }}" class="anime-cover">

        <div class="anime-info">
            <h1>{{ $anime['title'] }}</h1>

            <p class="anime-title-jp">{{ $anime['title_japanese'] }}</p>

            <div class="anime-genres">
                @foreach ($anime['genres'] as $genre)
                    <a href="{{ route('anime.genre', $genre['mal_id']) }}" class="badge">
                        {{ $genre['name'] }}
                    </a>
                @endforeach
            </div>

            <div class="anime-stats">
                <div><strong>⭐ Score</strong><br>{{ $anime['score'] }}</div>
                <div><strong>📺 Episodi</strong><br>{{ $anime['episodes'] }}</div>
                <div><strong>📡 Stato</strong><br>{{ $anime['status'] }}</div>
                <div><strong>📅 Anno</strong><br>{{ $anime['year'] }}</div>
                <div><strong>🔞 Rating</strong><br>{{ $anime['rating'] }}</div>
            </div>

            <h2 class="synopsis-title">Descrizione</h2>
            <p class="synopsis-text">{{ $anime['synopsis'] }}</p>

        </div>
    </div>

</x-layout>
