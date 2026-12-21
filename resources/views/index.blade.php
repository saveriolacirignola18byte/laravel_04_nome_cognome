<x-layout title="Tutti gli Articoli">
    <h1 class="mb-4">Tutti gli Articoli del Blog</h1>

    <div class="row">
        @foreach ($articles as $article)
            <div class="col-md-4 mb-4">
                <!-- Passaggio del dato strutturato tramite l'attributo :article -->
                <x-card :article="$article" />
            </div>
        @endforeach
    </div>
</x-layout>