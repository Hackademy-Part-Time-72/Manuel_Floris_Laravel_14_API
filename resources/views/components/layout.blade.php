<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'AnimeHub' }}</title>
    <link rel="stylesheet" href="{{ asset('css/anime.css') }}">
</head>

<body>
    <nav>
        <a href="{{ route('anime.index') }}">AnimeHub</a>
    </nav>

    <div class="container">
        {{ $slot }}
    </div>

</body>

</html>
