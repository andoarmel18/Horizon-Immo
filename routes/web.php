<?php

use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;




Route::middleware(["guest"])->group(function () {

    Route::get("/login", function () {
        return view('auth.login');
    })->name('login.page');

    Route::post("/login", [AuthController::class, "login"])->name('login');

    Route::get("/register", function () {
        return view("auth.register");
    })->name("register");

    Route::post('/register', [UserController::class, 'register'])->name('user.register');
    Route::get('/', [AnnonceController::class, 'showOffer'])->name('home');
    Route::get('/offre/image/{id}', [AnnonceController::class, 'showImage'])
        ->name('offre.image');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');



    Route::get('/create-offer', [AnnonceController::class, 'annonceCreateView'])->name('creation-offre');

    Route::post('/register-offer', [AnnonceController::class, 'offerRegister'])->name('gerister-offer');
});
