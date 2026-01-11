<?php

use App\Http\Controllers\berandaController;
use App\Http\Controllers\todoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [berandaController::class, 'beranda']);

Route::get('/about', function () {
    return view('about');
});

Route::get('/blog', function () {
    return view('blog');
});

Route::get('/contact', function () {
    return view('contact', ["nama" => "Relovian"]);
});

Route::get("/todo", [todoController::class, 'index'])->name('todo.index');
Route::post("/todo", [todoController::class, 'store'])->name('todo.store');

