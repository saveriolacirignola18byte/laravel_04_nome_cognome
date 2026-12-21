<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ArticleController extends Controller
{
    /**
     * @var array<int, array{id: int, title: string, captain: string, ship: string, description: string}>
     */
    private array $articles = [
        1 => [
            'id' => 1,
            'title' => 'La Maledizione della Prima Luna',
            'captain' => 'Jack Sparrow',
            'ship' => 'Perla Nera',
            'description' => 'Il capitano Jack Sparrow tenta di riprendersi la Perla Nera rubata dal malvagio capitan Barbossa.',
        ],
        2 => [
            'id' => 2,
            'title' => 'La Maledizione del Forziere Fantasma',
            'captain' => 'Davy Jones',
            'ship' => 'Olandese Volante',
            'description' => 'Jack Sparrow deve saldare il suo debito di sangue con il terribile Davy Jones, signore dei mari.',
        ],
        3 => [
            'id' => 3,
            'title' => 'Ai Confini del Mondo',
            'captain' => 'Hector Barbossa',
            'ship' => 'Perla Nera',
            'description' => 'I Pirati Nobili si uniscono per salvare Jack dallo scrigno di Davy Jones e affrontare la flotta inglese.',
        ],
    ];

    public function home(): View
    {
        return view('welcome');
    }

    public function index(): View
    {
        return view('index', ['articles' => $this->articles]);
    }

    public function show(int $id): View
    {
        abort_unless(array_key_exists($id, $this->articles), 404);

        return view('details', ['article' => $this->articles[$id]]);
    }
}
