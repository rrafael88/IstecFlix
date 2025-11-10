<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\FavoriteController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', [HomeController::class, 'hello'] )->name('world.welcome');
Route::get('/home', [HomeController::class, 'index'])->name('home');


//criar uma rota onde no futuro vão aparecer todos os utilizadores
Route::get('/admin-utilizadores', [UserController::class, 'allUsers'])->name('users.all')->middleware('auth');


//rota que mostra o formulário para inserir users
Route::get('/add-utilizadores', [UserController::class, 'addUser'])->name('users.add');
//rota com parametro que, ao clicar, mostra uma blade/view com os dados do user
Route::get('/show-user/{id}', [UserController::class, 'showUser'])->name('user.show');
Route::get('/delete-user/{id}', [UserController::class, 'deleteUser'])->name('user.delete');
//rota de post que pega nos dados do formulário e os envia para dentro do código
Route::post('/create-user',[UserController::class, 'storeUser'])->name('user.store');
Route::put('/update-user', [UserController::class, 'updateUser'])->name('user.update');


//rotas para tarefas
Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.all');
Route::get('/show_task/{id}', [TaskController::class, 'showTask'])->name('tasks.show');
Route::get('/delete_task/{id}', [TaskController::class, 'deleteTask'])->name('tasks.delete');

Route::get('/movies/{slug}', [MovieController::class, 'show'])->name('movies.show');
Route::post('/movies/{slug}/favorite', [FavoriteController::class, 'store'])
    ->middleware('auth')
    ->name('movies.favorite.store');
Route::delete('/movies/{slug}/favorite', [FavoriteController::class, 'destroy'])
    ->middleware('auth')
    ->name('movies.favorite.destroy');

Route::get('/hello_mundo', function(){
    return '<h5>Hello mundo !!</h5>';
})->name('world.hello');

Route::get('/world_hello/{name}', function($name){
    return '<h5>Hello '.$name.' !!</h5>';
});

//rotas de dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.home')->middleware('auth');


Route::fallback(function(){
    return view('fallback');
});
