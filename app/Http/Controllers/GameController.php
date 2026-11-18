<?php

namespace App\Http\Controllers;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
   public function index(Request $request)
    {
        $games = Game::all();
         $featured = Game::with('category', 'platforms')
            ->where('featured', true)
            ->first();

        $topRated = Game::with('category', 'platforms')
            ->orderByDesc('rating')
            ->limit(6)
            ->get();

        $games = Game::with('category', 'platforms')
            ->when($request->query('category'), fn ($query, $id) =>
                $query->where('category_id', $id))
            ->get();
        
        
        return view('home', [
            'games' => $games,
            'featured' => $featured,
            'topRated' => $topRated,
            'categories' => \App\Models\Category::all()
        ]);
    }

    public function show($id)
    {
        $game = Game::findOrFail($id);
        return view('game-detail', compact('game'));
    }   
}
