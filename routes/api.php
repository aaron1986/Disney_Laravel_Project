<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DisneyApiController;

Route::get('/characters', [DisneyApiController::class, 'index']);
