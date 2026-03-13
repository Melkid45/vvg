<?php

use App\Http\Controllers\ContactFormController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::post('/contact', ContactFormController::class)
    ->middleware('throttle:5,1')
    ->name('contact.submit');
