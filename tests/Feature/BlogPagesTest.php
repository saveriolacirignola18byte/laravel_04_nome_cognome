<?php

namespace Tests\Feature;

use Tests\TestCase;

class BlogPagesTest extends TestCase
{
    public function test_homepage_links_to_the_article_index(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Benvenuto nel Blog dei Pirati dei Caraibi')
            ->assertSee(route('articoli.index'));
    }

    public function test_index_shows_all_articles(): void
    {
        $this->get('/articoli')
            ->assertOk()
            ->assertSee('La Maledizione della Prima Luna')
            ->assertSee('La Maledizione del Forziere Fantasma')
            ->assertSee('Ai Confini del Mondo');
    }

    public function test_detail_page_shows_article_and_unknown_article_returns_404(): void
    {
        $this->get('/articoli/1')
            ->assertOk()
            ->assertSee('La Maledizione della Prima Luna')
            ->assertSee('Jack Sparrow')
            ->assertSee('Perla Nera');

        $this->get('/articoli/999')->assertNotFound();
    }
}
