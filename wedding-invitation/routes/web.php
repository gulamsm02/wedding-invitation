<?php

use Illuminate\Support\Facades\Route;

// Route untuk Landing Page (Welcome)
Route::get('/', function () {
    return view('welcome');
});


Route::get('/login', function () {
    return view('login'); // Ini akan memanggil file login.blade.php
})->name('login');

Route::get('/register', function () {
    return view('register'); // Ini akan memanggil file register.blade.php
})->name('register');