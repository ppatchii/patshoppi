<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here are the routes for the PatShoppi demo site (Plushies). Each route
| returns an Inertia page which is implemented in `resources/js/Pages`.
|
*/

Route::get('/', function () {
	return Inertia::render('Home');
});

Route::get('/products', function () {
	return Inertia::render('Products');
});

Route::get('/about', function () {
	return Inertia::render('About');
});

Route::get('/contact', function () {
	return Inertia::render('Contact');
});

