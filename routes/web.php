<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeopleController;

Route::get('/', [PeopleController::class, 'index']);
Route::post('/people', [PeopleController::class, 'store']);