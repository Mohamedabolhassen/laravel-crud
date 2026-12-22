<?php

use App\Http\Controllers\ProductConroller;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductConroller::class, 'index']);

Route::resource('products', ProductConroller::class);
