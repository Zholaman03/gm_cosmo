<?php
use Illuminate\Support\Facades\Route;use App\Http\Controllers\AuthController;
Route::get('/login',[AuthController::class,'create'])->name('login');Route::post('/login',[AuthController::class,'store']);Route::post('/logout',[AuthController::class,'destroy'])->name('logout');
