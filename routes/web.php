<?php

use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;




Route::middleware(["guest"])->group(function () {

    Route::get("/", [AuthController::class, "is_signed"])->name('login.page');

    Route::post("/", [AuthController::class, "login"])->name('login');

    Route::get("/register", function () {
        return view("auth.register");
    })->name("register");

    Route::post('/register', [UserController::class, 'register'])->name('user.register');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

    Route::get('/home', function () {
        return view('home.index');
    })->name('home');

    Route::get('/create-offer',[AnnonceController::class, 'annonceCreateView'])->name('creation-offre');

    Route::post('/register-offer', [AnnonceController::class, 'offerRegister'])->name('gerister-offer');

});
