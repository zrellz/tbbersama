<?php

use App\Http\Controllers\SupportController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::post('/support', [SupportController::class, 'send'])
    ->middleware('throttle:5,1')
    ->name('support.send');
