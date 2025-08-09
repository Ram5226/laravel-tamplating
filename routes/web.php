<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home.index');
Route::get('/login', [App\Http\Controllers\HomeController::class, 'login'])->name('home.login');
Route::get('/register', [App\Http\Controllers\HomeController::class, 'register'])->name('home.register');
Route::get('/profile', [App\Http\Controllers\HomeController::class, 'profile'])->name('home.profile');
Route::get('/blog/single', [App\Http\Controllers\HomeController::class, 'blogSingle'])->name('blog.single');




