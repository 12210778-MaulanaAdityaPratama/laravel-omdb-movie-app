<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
Route::middleware('check.login')->group(function () {
    Route::get('/movies', 'MovieController@index');
    Route::get('/movie/{imdbID}', 'HomeController@show')->name('movie.show');
    Route::get('/movies/fetch', 'HomeController@fetchMovies')->name('movies.fetch');
     Route::post('/favorites', 'favoriteController@store')->name('favorites.store');
    Route::get('/favorites', 'favoriteController@index')->name('favorites.index');
    Route::delete('/favorites/{id}', 'favoriteController@destroy')->name('favorites.destroy');
});
Route::get('lang/{locale}', function($locale){
    if(in_array($locale, ['en', 'id'])){
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');
