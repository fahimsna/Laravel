<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "Hi I am Fahim Shahriar Nur";
});
Route::get('/about', function () {
    return "Hi I am Fahim Shahriar Nur. I am a web developer.";
});