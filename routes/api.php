<?php
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
// Route::prefix('managerProduct')->group(function () {
//     Route::get('/all', [ProductController::class, 'getAll'])->name('managerProduct.getAll');
//     Route::delete('/deleteById/{id}', [ProductController::class, 'deleteById'])->name('managerProduct.remove');
//     Route::put('/updateById/{id}', [ProductController::class, 'updateById'])->name('managerProduct.update');
// });

// Route::prefix('managerOrder')->group(function () {
//     Route::get('/all', [OrderController::class, 'ListProductInOrderAdmin'])->name('managerOrder.getAll');
//     Route::put('/updateById/{id}', [OrderController::class, 'updateById'])->name('managerOrder.update');
// });