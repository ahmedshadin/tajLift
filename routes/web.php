<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

// Home page route

Route::get('/', [HomeController::class, 'index'])->name('home');