<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PortofolioController;
use App\Http\Middleware\ApiKey;
use Illuminate\Support\Facades\Route;

Route::middleware(ApiKey::class)->group(function () {
    Route::get('/portofolios', [PortofolioController::class, 'index']);

    Route::get('/portofolios/{portofolio}', [PortofolioController::class, 'show']);

    Route::get('/category', [CategoryController::class, 'index']);
    Route::get('/category/{category}', [CategoryController::class, 'show']);
});
