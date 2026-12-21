@props(['article'])

<div class="card h-100 shadow-sm">
    <div class="card-body">
        <h2 class="h5 card-title">{{ $article['title'] }}</h2>
        <h3 class="h6 text-secondary">Capitano: {{ $article['captain'] }}</h3>
        <p class="card-text">Nave: {{ $article['ship'] }}</p>
        <a href="{{ route('articoli.show', $article['id']) }}" class="btn btn-primary">
            Leggi scheda completa
        </a>
    </div>
</div>
