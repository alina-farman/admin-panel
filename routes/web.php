<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\PortfolioCategoryController;



// Route::get('/', function () {
    //     return view('welcome');
    // });


    // Authentication
    Route::get('/logout', [AuthController::class,'logout'])->name('logout')->middleware('auth');

    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/postRegister', [AuthController::class, 'postRegister'])->name('postRegister');


    Route::get('/', [AuthController::class,'login'])->name('login');
    Route::post('/postlogin', [AuthController::class,'postlogin'])->name('postlogin');


Route::get('/forgetPass', [ForgotPasswordController::class, 'showForm'])
    ->name('forgetPass');

Route::post('/forgetPass', [ForgotPasswordController::class, 'sendResetLink'])
    ->name('forgetPass.post');

    Route::post('send-mail',[EmailController::class,'sendEmail'])->name('sendEmail');

Route::middleware('auth')->group(function () {

    Route::get('/reset-password', [ResetPasswordController::class, 'showResetForm'])
        ->name('password.form');

    Route::post('/reset-password', [ResetPasswordController::class, 'updatePassword'])
        ->name('password.update');
});



// User
Route::middleware('auth')->name('user.')->group(function(){
    Route::get('/home', [FrontController::class, 'home'])->name('home');
    Route::get('/about',[FrontController::class,'about'])->name('about');
    Route::get('/events',[FrontController::class,'events'])->name('events');
    Route::get('/services',[FrontController::class,'services'])->name('services');
    Route::get('/portfolio',[FrontController::class,'portfolio'])->name('portfolio');
    Route::get('/portfolio-category',[FrontController::class,'portfolio-category'])->name('portfolio-category');
});

Route::prefix('/admin')->name('admin.')->group(function(){

    Route::get('/dashboard',[HomeController::class,'dashboard'])->name('dashboard')->middleware('auth');

    Route::prefix('/services')->name('services.')->group(function(){
        Route::get('/index',[ServiceController::class,'index'])->name('index');
        Route::get('/create',[ServiceController::class,'create'])->name('create');
        Route::post('/store',[ServiceController::class,'store'])->name('store');
        Route::get('/edit/{id}',[ServiceController::class,'edit'])->name('edit');
        Route::post('/update/{id}',[ServiceController::class,'update'])->name('update');
        Route::post('/delete/{id}',[ServiceController::class,'delete'])->name('delete');
    });

     Route::prefix('/portfolio')->name('portfolio.')->group(function(){
        Route::get('/index',[PortfolioController::class,'index'])->name('index');
        Route::get('/create',[PortfolioController::class,'create'])->name('create');
        Route::post('/store',[PortfolioController::class,'store'])->name('store');
        Route::get('/edit/{id}',[PortfolioController::class,'edit'])->name('edit');
        Route::post('/update/{id}',[PortfolioController::class,'update'])->name('update');
        Route::post('/delete/{id}',[PortfolioController::class,'delete'])->name('delete');
    });

     Route::prefix('/portfolio-category')->name('portfolio-categories.')->group(function(){
        Route::get('/index',[PortfolioCategoryController::class,'index'])->name('index');
        Route::get('/create',[PortfolioCategoryController::class,'create'])->name('create');
        Route::post('/store',[PortfolioCategoryController::class,'store'])->name('store');
        Route::get('/edit/{id}',[PortfolioCategoryController::class,'edit'])->name('edit');
        Route::post('/update/{id}',[PortfolioCategoryController::class,'update'])->name('update');
        Route::post('/delete/{id}',[PortfolioCategoryController::class,'delete'])->name('delete');
    });

     Route::prefix('/event')->name('events.')->group(function(){
        Route::get('/index',[DealController::class,'index'])->name('index');
        Route::get('/create',[DealController::class,'create'])->name('create');
        Route::post('/store',[DealController::class,'store'])->name('store');
        Route::get('/edit/{id}',[DealController::class,'edit'])->name('edit');
        Route::post('/update/{id}',[DealController::class,'update'])->name('update');
        Route::post('/delete/{id}',[DealController::class,'delete'])->name('delete');
    });
});
