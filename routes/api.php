<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DealController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\PortfolioController;
use App\Http\Controllers\Api\PortfolioCategoryController;
use App\Http\Controllers\Api\EventsController\EventsController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them
| will be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('/admin')->name('admin.')->group(function () {

         Route::prefix('/services')->name('services.')->group(function(){
        Route::get('/index',[ServiceController::class,'index'])->name('index');
        // Route::get('/create',[ServiceController::class,'create'])->name('create');
        // Route::post('/store',[ServiceController::class,'store'])->name('store');
        Route::get('/edit/{id}',[ServiceController::class,'edit'])->name('edit');
        Route::post('/update/{id}',[ServiceController::class,'update'])->name('update');
        Route::post('/delete/{id}',[ServiceController::class,'delete'])->name('delete');
    });

     Route::prefix('/portfolio')->name('portfolio.')->group(function(){
        Route::get('/index',[PortfolioController::class,'index'])->name('index');
        // Route::get('/create',[PortfolioController::class,'create'])->name('create');
        // Route::post('/store',[PortfolioController::class,'store'])->name('store');
        Route::get('/edit/{id}',[PortfolioController::class,'edit'])->name('edit');
        Route::post('/update/{id}',[PortfolioController::class,'update'])->name('update');
        Route::post('/delete/{id}',[PortfolioController::class,'delete'])->name('delete');
    });

     Route::prefix('/portfolio-category')->name('portfolio-categories.')->group(function(){
        Route::get('/index',[PortfolioCategoryController::class,'index'])->name('index');
        // Route::get('/create',[PortfolioCategoryController::class,'create'])->name('create');
        // Route::post('/store',[PortfolioCategoryController::class,'store'])->name('store');
        Route::get('/edit/{id}',[PortfolioCategoryController::class,'edit'])->name('edit');
        Route::post('/update/{id}',[PortfolioCategoryController::class,'update'])->name('update');
        Route::post('/delete/{id}',[PortfolioCategoryController::class,'delete'])->name('delete');
    });

     Route::prefix('/event')->name('events.')->group(function(){
        Route::get('/index',[DealController::class,'index'])->name('index');
        // Route::get('/create',[EventController::class,'create'])->name('create');
        // Route::post('/store',[EventController::class,'store'])->name('store');
        Route::get('/edit/{id}',[DealController::class,'edit'])->name('edit');
        Route::post('/update/{id}',[DealController::class,'update'])->name('update');
        Route::post('/delete/{id}',[DealController::class,'delete'])->name('delete');
    });
});
});
