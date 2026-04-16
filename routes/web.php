<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\UserController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $fproducts = Product::where('featured',true)->get();
    return view('welcome',compact('fproducts'));
})->name('home');

Route::get('/logout',[AuthenticatedSessionController::class,'destroy'])->name('logout');
Route::get('/cart',[CartController::class,'cart'])->name('cart');
Route::post('/cart/add/{id}',[CartController::class,'addToCart'])->name('cart.add');
Route::put('/cart/update/{id}',[CartController::class,'updateItem'])->name('cart.update');
Route::delete('/cart/delete/{id}',[CartController::class,'removeItem'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clearCart'])->name('cart.clear');
Route::resource('shop',ShopController::class)->parameters(['shop' => 'product']);
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dashboard',[UserController::class,'goDashboard'])->name('dashboard');
    Route::resource('categories',CategoryController::class);
    Route::resource('products',ProductController::class);
});

Route::middleware(['auth','admin'])->group(function () {
    Route::resource('categories',CategoryController::class);
    Route::resource('products',ProductController::class);
});

require __DIR__.'/auth.php';
