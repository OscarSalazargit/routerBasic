<?php

use Lib\Route;

// var_dump($_SERVER['REQUEST_URI']);
Route::get('/', function () {
    echo 'Hola desde el Home';
});

Route::get('/about', function () {
    echo 'Hola desde About';
});

Route::get('/contact', function () {
    echo 'Hola desde Contact';
});

Route::dispatch();
