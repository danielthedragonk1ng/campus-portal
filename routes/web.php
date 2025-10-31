<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home');
// Static page routes
Route::view('/about', 'pages.about');
// Dashboard
Route::view('/dashboard', 'pages.dashboard');

// You can add other static pages here, e.g. Route::view('/contact', 'pages.contact');
