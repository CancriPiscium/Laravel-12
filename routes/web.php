<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/contact', [PageController::class, 'contact']);
Route::get('/artikel', [PageController::class, 'artikel']);
Route::get('/index', [PageController::class, 'index']);
Route::get('/produk', [PageController::class, 'produk']);

Route::get('/show', [PageController::class, 'show']);

Route::get('/content', function () {
    $title = 'Harry Maguire';
    $content = 'harry potter and the deathly hallows: part 2';
    return view('content', compact('title', 'content'));
});
