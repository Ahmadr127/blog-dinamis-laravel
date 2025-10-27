<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layout.home', ['title' => 'Home Page']);
});
Route::get('/about', function () {
    return view('layout.about', ['title' => 'About Page']);
});
Route::get('/blog', function () {
    return view('layout.blog', ['title' => 'Blog Page']);
});
Route::get('/contact', function () {
    return view('layout.contact', ['title' => 'Contact Page']);
});
