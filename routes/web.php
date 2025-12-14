<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\backend\BlogController;
use App\Http\Controllers\Web\backend\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



Route::get('/', [UserController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');



// Route::get('/',[UserController::class,'index'])->middleware(['auth','verified'])->name('dashboard');
// Route::middleware(['auth','verified'])->group(function () {
    // Route::get('/users',[UserController::class,'userIndex'])->name('users');
//     Route::delete('users/{id}',[UserController::class,'destroy'])->name('users.destroy');
// });

Route::middleware(['auth','verified','role:admin|manager'])->group(function () {
    Route::get('/users',[UserController::class,'userIndex'])->name('users');
});


Route::middleware(['auth','verified','role:admin'])->group(function () {
    Route::delete('users/{id}',[UserController::class,'destroy'])->name('users.destroy');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
   Route::resource('blogs', BlogController::class);
});


require __DIR__.'/auth.php';