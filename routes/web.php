<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/response-controller',[TestController::class,'myFunction']);
Route::get('/return-int',[TestController::class,'returnInt']);
Route::get('/return-json',[TestController::class,'returnJson']);
Route::get('/return-ip', [TestController::class,'getIp']);
Route::post('/get-UserRequest', [TestController::class,'getUserRequest']);
Route::post('/set-Header', [TestController::class,'setHeader']);
Route::get('/set-setcookie', [TestController::class,'setcookie']);
Route::get('/getCookie', [TestController::class,'getCookie']);
Route::get('/deleteCookie', [TestController::class,'deleteCookie']);
