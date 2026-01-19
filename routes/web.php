<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('portofolio');
});
Route::get('/galery', function () {
    return view('home');
});


