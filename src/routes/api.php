<?php

use App\Http\Controllers\BookScrapeController;
use App\Http\Controllers\ScrapeController;
use Illuminate\Support\Facades\Route;


Route::get('/books', [BookScrapeController::class, 'index']);
Route::get('/books/{id}', [BookScrapeController::class, 'show'])->whereNumber('id');

Route::post('/scrape', [ScrapeController::class, 'store']);
Route::get('/scrape/{id}', [ScrapeController::class, 'show'])
    ->whereNumber('id');
