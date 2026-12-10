<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');


Route::get('/about-us', [PageController::class, 'about'])->name('about');


Route::get('/hello',   [PageController::class, 'hello']);
Route::get(
    '/hello/{nom}',
    [PageController::class, 'nom']
);

Route::get(
    '/hello/{sexe}/{nom}',
    [PageController::class, 'Gendernom']
);

Route::get(
    '/list-users',
    [PageController::class, 'list']
)->name('list');
Route::get(
    '/products',
    [ProductController::class, 'products']
)->name('products');

Route::get(
    '/product/{id}',
    [ProductController::class, 'product']
)->name('product');

Route::get(
    '/products/add',
    [ProductController::class, 'add']
)->name('product.add');

Route::post(
    '/products/add',
    [ProductController::class, 'store']
)->name('product.store');

Route::get(
    '/products/edit/{id}',
    [ProductController::class, 'edit']
)->name('product.edit');
Route::post(
    '/products/update/{id}',
    [ProductController::class, 'modifier']
)->name('product.modifier');

Route::delete('/products/delete/{id}', [ProductController::class, 'delete'])
    ->name('product.delete');

