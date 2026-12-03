<?php

namespace App\Http\Controllers;

class BlogController extends Controller
{
    public function home()
    {
        $posts = array_slice($this->posts(), 0, 3);

        return view('blog.home', compact('posts'));
    }

    public function index()
    {
        $posts = $this->posts();

        return view('blog.index', compact('posts'));
    }

    public function show(int $id)
    {
        $post = collect($this->posts())->firstWhere('id', $id);

        abort_if($post === null, 404);

        return view('blog.show', compact('post'));
    }

    private function posts(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Un piccolo passo alla volta',
                'category' => 'Abitudini',
                'date' => '3 dicembre 2026',
                'excerpt' => 'Le idee migliori diventano progetti quando iniziamo con un passo semplice.',
                'body' => 'Non serve avere tutto chiaro prima di cominciare. Scegliere una cosa piccola e dedicarle un po’ di tempo ogni giorno rende il percorso più facile da seguire.',
            ],
            [
                'id' => 2,
                'title' => 'Fare spazio alle idee',
                'category' => 'Creatività',
                'date' => '28 novembre 2026',
                'excerpt' => 'Una pausa e un foglio bianco possono aiutare a vedere le cose da un’altra prospettiva.',
                'body' => 'Quando siamo sempre di corsa, anche le idee più interessanti fanno fatica a emergere. Prendersi una pausa, fare una passeggiata o annotare i pensieri aiuta a rimettere a fuoco ciò che conta.',
            ],
            [
                'id' => 3,
                'title' => 'Imparare facendo',
                'category' => 'Apprendimento',
                'date' => '20 novembre 2026',
                'excerpt' => 'Provare, sbagliare e riprovare è un modo concreto per imparare qualcosa di nuovo.',
                'body' => 'Leggere e studiare è importante, ma mettere in pratica quello che abbiamo imparato ci permette di ricordarlo meglio. Un progetto semplice è un buon posto da cui partire.',
            ],
            [
                'id' => 4,
                'title' => 'La bellezza delle cose semplici',
                'category' => 'Vita quotidiana',
                'date' => '12 novembre 2026',
                'excerpt' => 'A volte basta prestare attenzione ai piccoli momenti della giornata.',
                'body' => 'Un caffè bevuto con calma, una chiacchierata o qualche minuto all’aria aperta possono cambiare il ritmo di una giornata. Sono momenti piccoli, ma vale la pena notarli.',
            ],
        ];
    }
}
