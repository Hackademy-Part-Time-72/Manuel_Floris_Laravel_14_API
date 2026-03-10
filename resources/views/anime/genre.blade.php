<x-layout :title="'Anime - ' . $genreName">

    <a href="{{ route('anime.index') }}" class="back-link">← Torna alle categorie</a>

    <h1>🎬 {{ $genreName }}</h1>

    @if (empty($animes))
        <p>Nessun anime trovato per questa categoria.</p>
    @else
        <div class="grid">
            @foreach ($animes as $anime)
                <div class="card">
                    <a href="{{ route('anime.show', $anime['mal_id']) }}">
                        @if (!empty($anime['images']['jpg']['image_url']))
                            <img src="{{ $anime['images']['jpg']['image_url'] }}" alt="{{ $anime['title'] }}">
                        @endif
                        {{ $anime['title'] }}
                        @if (!empty($anime['score']))
                            <div class="count">⭐ {{ $anime['score'] }}</div>
                        @endif
                    </a>
                </div>
            @endforeach
        </div>
    @endif

</x-layout>
