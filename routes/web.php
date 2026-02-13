<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('buscar', function (Request $request) {
    $query = trim((string) $request->query('q', ''));

    return view('pages.search', [
        'query' => $query,
    ]);
})->name('search');

require __DIR__.'/settings.php';
