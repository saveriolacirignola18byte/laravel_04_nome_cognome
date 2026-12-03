<x-layout :title="$post['title']">
    <article class="mx-auto article-content">
        <a class="link-primary text-decoration-none" href="{{ route('articles.index') }}">&larr; Tutti gli articoli</a>
        <header class="my-4">
            <span class="badge text-bg-primary-subtle text-primary-emphasis">{{ $post['category'] }}</span>
            <p class="small text-secondary mt-3 mb-2">{{ $post['date'] }}</p>
            <h1 class="display-5 fw-bold">{{ $post['title'] }}</h1>
            <p class="lead text-secondary">{{ $post['excerpt'] }}</p>
        </header>
        <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">
            <p class="mb-0 lh-lg">{{ $post['body'] }}</p>
        </div>
    </article>
</x-layout>
