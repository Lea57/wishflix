<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class WishlistController extends Controller 
{
    public function index()
    {
    
        $games = Auth::user()
            ->games()
            ->with(['category', 'platforms'])
            ->get();

        return view('wishlist', compact('games'));

    }

    public function store(Request $request, Game $game) 
    { 
        $request->user()->wishlist()->syncWithoutDetaching($game->id);
        return back()->with('success', 'Jeu ajouté à votre wishlist !');
    }



    public function destroy (Request $request, Game $game)
    {
        Auth::user()->games()->detach($game->id);
        return back()->with('success', 'Le jeu a bien été retiré de votre wishlist.');
    }
}
