<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard')->name('dashboard');
Route::view('/data-guru', 'guru')->name('guru');
Route::view('/about', 'about')->name('about');