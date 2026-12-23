<?php

use App\Http\Controllers\PictureController;
use Illuminate\Support\Facades\Route;


Route::redirect('/', '/pictures');
Route::resource('/pictures', PictureController::class)->name('pictures', PictureController::class);