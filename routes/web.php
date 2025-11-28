<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});


Route::get("test", function(){
    return "hallo Edi Ganteng";
});


Route::get("blog", function(){
    return view("blog");
});


Route::resource('/products', ProductController::class);