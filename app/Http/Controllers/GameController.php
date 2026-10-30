<?php

namespace App\Http\Controllers;

class GameController extends Controller
{
    private array $games = [
        1 => [
            'title' => 'The Witcher 3',
            'synopsis' => 'Une aventure dans un monde fantastique.',
            'release_year' => 2015,
            'rating' => 9.5,
            'category' => 'RPG',
            'platforms' => 'PC, PS5, Xbox',
            'cover_url' => 'https://via.assets.so/game.png?id=1&q=95&w=300&h=450&fit=cover',
        ],
        2 => [
            'title' => 'Minecraft',
            'synopsis' => 'Construisez et explorez un monde infini.',
            'release_year' => 2011,
            'rating' => 9.0,
            'category' => 'Sandbox',
            'platforms' => 'PC, Switch, PS5',
            'cover_url' => 'https://via.assets.so/game.png?id=2&q=95&w=300&h=450&fit=cover',
        ],
        3 => [
            'title' => 'Mario Kart 8 Deluxe',
            'synopsis' => 'Courses fun et compétitives.',
            'release_year' => 2017,
            'rating' => 9.2,
            'category' => 'Course',
            'platforms' => 'Switch',
            'cover_url' => 'https://via.assets.so/game.png?id=3&q=95&w=300&h=450&fit=cover',
        ],
        4 => [
            'title' => 'Elden Ring',
            'synopsis' => 'Un monde ouvert rempli de défis.',
            'release_year' => 2022,
            'rating' => 9.7,
            'category' => 'Action RPG',
            'platforms' => 'PC, PS5, Xbox',
            'cover_url' => 'https://via.assets.so/game.png?id=4&q=95&w=300&h=450&fit=cover',
        ],
    ];

    public function index()
    {
        return view('home', [
            'games' => $this->games,
        ]);
    }

    public function show(int $id)
    {
        abort_unless(isset($this->games[$id]), 404);

        return view('game-detail', [
            'game' => $this->games[$id],
            'id' => $id,
        ]);
    }
}
