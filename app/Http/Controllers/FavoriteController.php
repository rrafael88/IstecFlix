<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function store(Request $request, string $slug): RedirectResponse
    {
        $movie = collect(config('movies.catalog', []))->firstWhere('slug', $slug);

        if (!$movie) {
            abort(404);
        }

        $request->user()
            ->favorites()
            ->firstOrCreate([
                'movie_slug' => $slug,
            ]);

        return back()->with('status', 'Filme adicionado aos favoritos.');
    }

    public function destroy(Request $request, string $slug): RedirectResponse
    {
        $movie = collect(config('movies.catalog', []))->firstWhere('slug', $slug);

        if (!$movie) {
            abort(404);
        }

        Favorite::where('user_id', $request->user()->id)
            ->where('movie_slug', $slug)
            ->delete();

        return back()->with('status', 'Filme removido dos favoritos.');
    }
}
