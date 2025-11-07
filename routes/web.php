<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('upload-image', [ImageController::class, 'uploading']);

Route::post('uploads', [ImageController::class, 'uploadimage']);

Route::get('retrieveImage', [ImageController::class, 'retrieveImage']);
