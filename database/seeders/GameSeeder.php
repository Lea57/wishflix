<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $games = [
            [
                'title' => 'The Witcher 3',
                'synopsis' => "Incarnez Geralt de Riv, un chasseur de monstres professionnel, dans un monde ouvert fantastique.",
                'release_year' => 2015,
                'rating' => 4.8,
                'playtime_hours' => 100,
                'cover_url' => 'https://via.assets.so/game.png?id=1&q=95&w=300&h=450&fit=cover',
                'status' => 'disponible',
                'category_id' => 1,
                'platforms' => [1, 2, 3], // PC, PS5, Xbox
            ],

            [
                'title' => 'Elden Ring',
                'synopsis' => "Un RPG d'action en monde ouvert développé par FromSoftware et George R.R. Martin.",
                'release_year' => 2022,
                'rating' => 4.9,
                'playtime_hours' => 80,
                'cover_url' => 'https://via.assets.so/game.png?id=2&q=95&w=300&h=450&fit=cover',
                'status' => 'disponible',
                'category_id' => 2,
                'platforms' => [1, 2, 3], // PC, PS5, Xbox
            ],

            [
                'title' => 'Cyberpunk 2077',
                'synopsis' => 'Plongez dans Night City, une mégalopole obsédée par le pouvoir, le glamour et les modifications corporelles.',
                'release_year' => 2020,
                'rating' => 4.5,
                'playtime_hours' => 60,
                'cover_url' => 'https://via.assets.so/game.png?id=3&q=95&w=300&h=450&fit=cover',
                'status' => 'disponible',
                'category_id' => 1,
                'platforms' => [1, 2, 3], // PC, PS5, Xbox
            ],

            [
                'title' => 'Red Dead Redemption 2',
                'synopsis' => "L'épopée de hors-la-loi Arthur Morgan et de la bande de Dutch van der Linde.",
                'release_year' => 2018,
                'rating' => 4.7,
                'playtime_hours' => 120,
                'cover_url' => 'https://via.assets.so/game.png?id=4&q=95&w=300&h=450&fit=cover',
                'status' => 'disponible',
                'category_id' => 3,
                'platforms' => [1, 2, 3], // PC, PS5, Xbox
            ],

            [
                'title' => 'The Legend of Zelda: Breath of the Wild',
                'synopsis' => "Explorez le royaume d'Hyrule dans ce jeu d'action-aventure en monde ouvert.",
                'release_year' => 2017,
                'rating' => 4.9,
                'playtime_hours' => 90,
                'cover_url' => 'https://via.assets.so/game.png?id=5&q=95&w=300&h=450&fit=cover',
                'status' => 'disponible',
                'category_id' => 3,
                'platforms' => [4], // Switch
            ],

            [
                'title' => 'God of War',
                'synopsis' => "Incarnez Kratos dans une aventure épique à travers la mythologie nordique.",
                'release_year' => 2018,
                'rating' => 4.8,
                'playtime_hours' => 50,
                'cover_url' => 'https://via.assets.so/game.png?id=6&q=95&w=300&h=450&fit=cover',
                'status' => 'disponible',
                'category_id' => 2,
                'platforms' => [1, 2], // PC, PS5
            ],
            
            
        ];

        foreach ($games as $data) {

            $platforms = $data['platforms'];

            unset($data['platforms']);

            $game = Game::create($data);

            $game->platforms()->attach($platforms);
        }
    }
}