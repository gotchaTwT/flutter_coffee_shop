<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home']);
Route::get('/testimonials', [PageController::class, 'testimonials']);
Route::get('/products', [PageController::class, 'products']);
Route::get('/contact', [PageController::class, 'contact']);
