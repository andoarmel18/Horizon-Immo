<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;




Route::middleware(["guest"])->group(function () {

    Route::get("/", [AuthController::class, "is_signed"])->name('login.page');

    Route::post("/", [AuthController::class, "login"])->name('login');

    Route::get("/register", function () {
        return view("auth.register");
    })->name("register");

    Route::post('/register', [UserController::class, 'register'])->name('user.register');
});
