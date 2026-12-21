@props(['title'])

<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Pirati dei Caraibi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex min-vh-100 flex-column bg-light">
    <nav class="navbar navbar-expand-lg bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('homepage') }}">Pirati dei Caraibi</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Apri il menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link {{ request()->routeIs('homepage') ? 'active' : '' }}" href="{{ route('homepage') }}">Home</a>
                    <a class="nav-link {{ request()->routeIs('articoli.*') ? 'active' : '' }}" href="{{ route('articoli.index') }}">Articoli</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1 py-5">
        <div class="container">
            {{ $slot }}
        </div>
    </main>

    <footer class="border-top bg-white py-4">
        <div class="container text-center text-secondary">
            <small>Esplora le avventure dei Pirati dei Caraibi.</small>
        </div>
    </footer>
</body>
</html>