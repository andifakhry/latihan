<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\stockopnameController;
use App\Http\Controllers\todolistController;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('stockopname', [StockOpnameController::class, 'index'])->name('stockopname.index');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('todolist', [TodoListController::class, 'index'])->name('TodoList.index');

});
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';