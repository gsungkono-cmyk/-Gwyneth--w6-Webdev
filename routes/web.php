<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhotoboothController;

Route::get('/', [PhotoboothController::class, 'home'])->name('home'); 
Route::get('/about', [PhotoboothController::class, 'about'])->name('about');
Route::get('/services', [PhotoboothController::class, 'services'])->name('services');
Route::get('/contact', [PhotoboothController::class, 'contact'])->name('contact');

