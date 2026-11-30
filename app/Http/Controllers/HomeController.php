<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Game::with('category')->where('status', 'rilis')->latest('release_date')->first()
            ?? Game::with('category')->latest()->first();
        $games = Game::with('category')->latest()->take(3)->get();

        return view('home', compact('featured', 'games'));
    }

    public function catalog(Request $request)
    {
        $q = $request->query('q');
        $cat = $request->query('kategori');

        $games = Game::with('category')
            ->when($q, fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                    ->orWhere('short_description', 'like', "%{$q}%");
            }))
            ->when($cat, fn ($query) => $query->where('category_id', $cat))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('games.catalog', compact('games', 'categories', 'q', 'cat'));
    }

    public function show(Game $game)
    {
        $game->load('category', 'screenshots');

        return view('games.show', compact('game'));
    }
}
