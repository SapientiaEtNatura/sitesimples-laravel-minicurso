<?php

use App\Http\Controllers\PostagemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/index', [PostagemController::class, 'index'])->name('index');