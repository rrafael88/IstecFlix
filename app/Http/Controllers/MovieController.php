<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MovieController extends Controller
{
    public function show(string $slug)
    {
        $movies = collect(config('movies.catalog', []));
        $movie = $movies->firstWhere('slug', $slug);

        if (!$movie) {
            abort(404);
        }

        $relatedMovies = $movies
            ->where('slug', '!=', $slug)
            ->shuffle()
            ->take(6)
            ->values();

        $isFavorite = Auth::check() && Auth::user()->hasFavoritedMovie($slug);

        return view('movies.show', [
            'movie' => $movie,
            'relatedMovies' => $relatedMovies,
            'isFavorite' => $isFavorite,
        ]);
    }
}
