<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('users.index');
});

Route::prefix('users')->name('users.')->group(function() {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/create', [UserController::class, 'create'])->name('create');
    Route::post('/', [UserController::class, 'store'])->name('store');
    Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
    Route::put('/{user}', [UserController::class, 'update'])->name('update');
    Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
});

Route::prefix('blogs')->name('blogs.')->group(function(){
    Route::get('/', [BlogController::class, 'index'])->name('index');
    Route::get('/create', [BlogController::class, 'create'])->name('create');
    Route::post('/', [BlogController::class, 'store'])->name('store');
    Route::get('/{user}/edit', [BlogController::class, 'edit'])->name('edit');
    Route::put('/{user}', [BlogController::class, 'update'])->name('update');
    Route::delete('/{user}', [BlogController::class, 'destroy'])->name('destroy');
    Route::get('/{blog}', [BlogController::class, 'show'])->name('show');
});

Route::view('/trash', 'Pages.trashpage')->name('trash.index');
