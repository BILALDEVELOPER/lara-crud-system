<?php

use App\Http\Controllers\productcontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

route::get('/product', [productcontroller::class, 'index'])->name('products.index');
route::get('/product/create', [productcontroller::class, 'create'])->name('products.create');
route::post('/product', [productcontroller::class, 'store'])->name('products.store');
route::get('/product/{product}/edit', [productcontroller::class, 'edit'])->name('products.edit');
route::put('/product/{product}/update', [productcontroller::class, 'update'])->name('products.update');
route::delete('/product/{product}/delete', [productcontroller::class, 'delete'])->name('products.delete');
