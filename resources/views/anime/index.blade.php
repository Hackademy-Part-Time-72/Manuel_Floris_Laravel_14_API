<x-layout title="Categorie Anime">

    <h1>📚 Categorie Anime</h1>

    @if (empty($genres))
        <p>Nessuna categoria trovata.</p>
    @else
        <div class="grid">
            @foreach ($genres as $genre)
                <div class="card">
                    <a href="{{ route('anime.genre', $genre['mal_id']) }}">
                        {{ $genre['name'] }}
                        <div class="count">{{ $genre['count'] ?? '' }} anime</div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif

</x-layout>
