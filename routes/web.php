<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RpgController;
Route::get('/', [RpgController::class,'index']);
Route::get('/rpg/me', [RpgController::class,'me']);
Route::post('/rpg/register', [RpgController::class,'register'])->middleware('throttle:10,1');
Route::post('/rpg/login', [RpgController::class,'login'])->middleware('throttle:10,1');
foreach (['state','name','password','logout'] as $action) Route::post('/rpg/'.$action,[RpgController::class,$action]);
