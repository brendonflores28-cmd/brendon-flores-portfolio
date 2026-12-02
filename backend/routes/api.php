<?php

use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/portfolio', [PortfolioController::class, 'show']);
Route::post('/contact', [ContactMessageController::class, 'store'])->middleware('throttle:5,1');
