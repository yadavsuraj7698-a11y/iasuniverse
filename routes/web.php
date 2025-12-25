<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/ribigen', function () {
    return view('ribigen');
})->name('ribigen');
