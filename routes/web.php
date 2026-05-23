<?php

use App\Http\Controllers\PostagemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
 
Route::get('/index', [PostagemController::class, 'index'])->name('index');

Route::get('/postagens/create', [PostagemController::class, 'create'])->name('postagens.create');

Route::post('/postagens', [PostagemController::class, 'store'])->name('postagens.store');