<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/frames', function () {
    return view('uts');
});

Route::get('/bunga', function () {
    return view('bunga');
});

Route::get('/', function () {
    return view('uts');
})->name('uts.a');

Route::get('/bunga', function () {
    return view('bunga');
})->name('uts.b');