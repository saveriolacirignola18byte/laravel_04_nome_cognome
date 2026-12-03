<x-layout title="Articoli">
    <header class="mb-5">
        <p class="text-primary fw-semibold mb-1">Il blog</p>
        <h1 class="display-6 fw-bold">Tutti gli articoli</h1>
        <p class="text-secondary mb-0">Leggi tutte le storie e le idee pubblicate su Diario Aperto.</p>
    </header>

    <div class="row g-4">
        @foreach ($posts as $post)
            <div class="col-md-6 col-lg-4">
                <x-article-card :post="$post" />
            </div>
        @endforeach
    </div>
</x-layout>
