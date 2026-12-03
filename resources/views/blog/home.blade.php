<x-layout title="Home">
    <section class="rounded-4 bg-white p-4 p-md-5 mb-5 shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <p class="text-primary fw-semibold mb-2">Benvenuto su Diario Aperto</p>
                <h1 class="display-5 fw-bold">Idee semplici, storie da condividere.</h1>
                <p class="lead text-secondary mb-0">
                    Uno spazio per leggere e raccogliere pensieri su creatività, abitudini e vita di tutti i giorni.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a class="btn btn-primary btn-lg" href="{{ route('articles.index') }}">Scopri tutti gli articoli</a>
            </div>
        </div>
    </section>

    <section>
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <p class="text-primary fw-semibold mb-1">Dal blog</p>
                <h2 class="h3 mb-0">Gli ultimi articoli</h2>
            </div>
            <a class="link-primary text-decoration-none" href="{{ route('articles.index') }}">Vedi tutti</a>
        </div>

        <div class="row g-4">
            @foreach ($posts as $post)
                <div class="col-md-6 col-lg-4">
                    <x-article-card :post="$post" />
                </div>
            @endforeach
        </div>
    </section>
</x-layout>
