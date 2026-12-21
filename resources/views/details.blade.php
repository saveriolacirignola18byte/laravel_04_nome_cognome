<x-layout :title="$article['title']">
    <div class="card p-4 shadow-sm bg-white">
        <h1 class="display-5">{{ $article['title'] }}</h1>
        <h4 class="text-secondary">Capitano: {{ $article['captain'] }}</h4>
        <h5 class="text-muted">Nave: {{ $article['ship'] }}</h5>
        <hr>
        <p class="fs-5">{{ $article['description'] }}</p>

        <div class="mt-4">
            <a href="{{ route('articoli.index') }}" class="btn btn-outline-secondary">← Torna all'indice degli articoli</a>
        </div>
    </div>
</x-layout>