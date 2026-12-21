<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductConroller;

Route::get('/',function(){return view('products');}) ;


Route::resource('products',ProductConroller::class) ;