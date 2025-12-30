<?php

use App\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('list',[SellerController::class,'list']);

Route::get('many',[SellerController::class,'manyRel']);
Route::get('manyToOne',[SellerController::class,'manyToOne']);