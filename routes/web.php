<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web;
Route::get('/',[Web::class,'login'])->name('login')->middleware('guest');
Route::post('/',[Web::class,'authenticate'])->middleware('throttle:10,1');
Route::middleware('auth')->group(function(){Route::view('/panel','panel')->name('dashboard');Route::get('/rifa',[Web::class,'rifa']);Route::post('/rifa',[Web::class,'reserve']);Route::get('/buscar',[Web::class,'search']);Route::get('/premios',[Web::class,'premios']);Route::view('/subir','subir');Route::post('/subir',[Web::class,'upload']);Route::get('/archivos',[Web::class,'files']);Route::get('/archivos/{name}',[Web::class,'file']);Route::post('/salir',[Web::class,'logout']);});
