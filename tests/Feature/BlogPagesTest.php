<?php

namespace Tests\Feature;

use Tests\TestCase;

class BlogPagesTest extends TestCase
{
    public function test_homepage_shows_recent_articles(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Gli ultimi articoli')
            ->assertSee('Un piccolo passo alla volta');
    }

    public function test_index_shows_all_articles(): void
    {
        $this->get('/articoli')
            ->assertOk()
            ->assertSee('Tutti gli articoli')
            ->assertSee('La bellezza delle cose semplici');
    }

    public function test_detail_page_shows_article_and_unknown_article_returns_404(): void
    {
        $this->get('/articoli/1')
            ->assertOk()
            ->assertSee('Un piccolo passo alla volta')
            ->assertSee('Non serve avere tutto chiaro prima di cominciare.');

        $this->get('/articoli/999')->assertNotFound();
    }
}
