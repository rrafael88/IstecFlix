<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //aqui vamos colocar todas as funções que precisarmos
    public function index() {

        $helloworld = 'hello mundo';
        $istecInfo = [
            'name' => 'Istec',
            'address' => 'Rua do Istec',
            'email' => 'Istec@gmail.com'
        ];

        $movies = collect(config('movies.catalog', []));
        $favoriteSlugs = auth()->check()
            ? auth()->user()->favorites()->pluck('movie_slug')->values()
            : collect();
        $favoriteMovies = $movies->whereIn('slug', $favoriteSlugs)->values();

        return view('home', compact('helloworld', 'istecInfo', 'movies', 'favoriteMovies', 'favoriteSlugs'));
    }


    public function hello() {
        return view('welcome');
    }
}
