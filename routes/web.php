<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome'); // shows the Blade that mounts your React app
})->name('home');

require __DIR__.'/auth.php'; // keep Breeze auth routes working (/login, /register, etc.)
