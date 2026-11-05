<?php

namespace App\Http\Controllers;
use App\Models\Game;

class GameController extends Controller
{
   public function index()
    {
        $games = Game::all();
        return view('home', compact('games'));
    }

    public function show($id)
    {
        $game = Game::findOrFail($id);
        return view('game-detail', compact('game'));
    }   
}
