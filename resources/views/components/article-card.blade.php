@props(['post'])

<article class="card h-100 border-0 shadow-sm article-card">
    <div class="card-body d-flex flex-column p-4">
        <div class="mb-3">
            <span class="badge text-bg-primary-subtle text-primary-emphasis">{{ $post['category'] }}</span>
        </div>
        <p class="small text-secondary mb-2">{{ $post['date'] }}</p>
        <h2 class="h4 card-title">{{ $post['title'] }}</h2>
        <p class="card-text text-secondary">{{ $post['excerpt'] }}</p>
        <a class="mt-auto link-primary text-decoration-none fw-semibold" href="{{ route('articles.show', $post['id']) }}">
            Leggi l'articolo <span aria-hidden="true">&rarr;</span>
        </a>
    </div>
</article>
