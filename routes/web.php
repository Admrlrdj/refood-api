<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/grafik-receivers', function () {
    return view('grafik_receivers');
});