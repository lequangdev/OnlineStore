<?php


use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('login')-> group(function() {
    Route::get('/',[UserController::class,'showLoginForm'])->name('login.form');
    Route::post('/',[UserController::class,'loginUser'])->name('login.store');
});

Route::prefix('register')-> group(function() {
    Route::get('/',[UserController::class,'showRegisterForm'])->name('register.form');
    Route::post('/',[UserController::class,'registerUser'])->name('register.store');
});
// view menu
Route::get('/', function () {
    return view('backend.home.menu');
})->name('menu.view');
// api menu
Route::prefix('menu')-> group(function() {
    Route::get('/all',[ProductController::class,'getAll'])->name('menu.getAll');
    Route::get('/getByName',[ProductController::class,'searchProductByName'])->name('menu.getByName');
});
// view cart
Route::get('/cart', function () {
    return view('backend.home.cart');
})->name('cart.view');
// api cart
Route::prefix('api/cart')-> group(function() {
    Route::get('/all',[CartController::class,'ListProductInCart'])->name('cart.getAll');
    Route::post('/insert',[CartController::class,'create'])->name('cart.add');
    Route::delete('/deleteById/{id}',[CartController::class,'deleteById'])->name('cart.remove');
});
// view order
Route::get('/order', function () {
    return view('backend/home/order');
}); 
// api order
Route::prefix('api/order')-> group(function() {
    Route::post('/insert',[OrderController::class,'create'])->name('order.add');
    Route::post('/insertList',[OrderController::class,'createMany'])->name('order.addList');
    Route::get('/getAllById',[OrderController::class,'ListProductInOrder'])->name('order.getAllById');
});
// view manager
Route::get('/manager/{id}', [UserController::class, 'checkRoleAdmin'])->defaults('view', 'backend.home.manager');
// api manager
Route::prefix('api/manager')-> group(function() {
    Route::post('/insert',[ProductController::class,'create'])->name('managerProduct.add');
});

// web.php
Route::prefix('managerProduct')->group(function() {
    Route::get('/{id}', [UserController::class, 'checkRoleAdmin'])
         ->defaults('view', 'backend.home.managerProduct');
});
// api manager/product
Route::prefix('api/managerProduct')-> group(function() {
    Route::get('/all',[ProductController::class,'getAll'])->name('managerProduct.getAll');
    Route::delete('/deleteById/{id}',[ProductController::class,'deleteById'])->name('managerProduct.remove');
    Route::put('/updateById/{id}',[ProductController::class,'updateById'])->name('managerProduct.update');
});

// view manager/Order
Route::prefix('managerOrder')->group(function() {
    Route::get('/{id}', [UserController::class, 'checkRoleAdmin'])->defaults('view', 'backend.home.managerOrder');
});
Route::prefix('api/managerOrder')->group(function () {
    Route::get('/all', [OrderController::class, 'ListProductInOrderAdmin'])->name('managerOrder.getAll');
    Route::put('/updateById/{id}', [OrderController::class, 'updateById'])->name('managerOrder.update');
});


