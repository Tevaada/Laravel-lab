<?php

use Illuminate\Support\Facades\Route;


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/categories',[App\Http\Controllers\CategoryController::class,'index']);

// Page Routes
Route::get('/', [App\Http\Controllers\PageController::class, 'index'])->name('pages.home');
Route::get('/services', [App\Http\Controllers\PageController::class, 'services'])->name('pages.services');

// Backend Routes
Route::group([
    'middleware' => 'auth'
], function () {
    Route::resource('/backend/services', App\Http\Controllers\Backend\ServiceController::class);

    Route::get('/backend/room-types', [App\Http\Controllers\Backend\RoomTypeController::class, 'index'])
        ->name('room-types.index');
    
    Route::get('/backend/room-types/create', [App\Http\Controllers\Backend\RoomTypeController::class, 'create'])
    ->name('room-types.create');

    Route::post('/backend/room-types', [App\Http\Controllers\Backend\RoomTypeController::class, 'store'])
        ->name('room-types.store');
});