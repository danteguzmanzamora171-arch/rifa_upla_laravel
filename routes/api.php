<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api;
Route::post('/login',[Api::class,'login'])->middleware('throttle:10,1');
Route::middleware('jwt')->group(function(){Route::get('/participantes',[Api::class,'participantes']);Route::get('/premios',[Api::class,'premios']);Route::post('/participantes',[Api::class,'create']);Route::put('/participantes/{id}',[Api::class,'update'])->whereNumber('id');Route::delete('/participantes/{id}',[Api::class,'delete'])->whereNumber('id');Route::post('/salir',[Api::class,'logout']);Route::post('/registrar',[Api::class,'create']);Route::post('/actualizar',[Api::class,'update']);Route::get('/eliminar',[Api::class,'delete']);});
