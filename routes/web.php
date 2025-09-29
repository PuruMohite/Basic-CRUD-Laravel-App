<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
//Get route example
Route::get('/', function () {
    return view('home');
});

Route::resource('posts', PostController::class);
