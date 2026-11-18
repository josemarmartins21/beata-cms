<?php

use App\Http\Controllers\BusinessHourController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::resource('pages', PageController::class);
Route::resource('business-hours', BusinessHourController::class)->except(['show', 'create', 'edit']);
