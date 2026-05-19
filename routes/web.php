<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/about-us', function () {
    return view('about');
})->name('about');

Route::get('/our-services', function () {
    return view('services');
})->name('services');

Route::get('/blogs', function () {
    return view('blogs');
})->name('blogs');

Route::get('/contact-us', function () {
    return view('contact');
})->name('contact');
