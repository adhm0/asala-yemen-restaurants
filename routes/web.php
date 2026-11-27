<?php

use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/menu', MenuController::class)->name('menu');

Route::post('/contact', [ContactMessageController::class, 'store'])->name('contact.store');
