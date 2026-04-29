<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::get('/posts/trash', [PostController::class, 'trash'])->middleware('auth')->name('posts.trash');
Route::get('/posts/delete/{id}', [PostController::class, 'delete'])->middleware('auth')->name('posts.delete');
Route::post('/posts/{id}/restore', [PostController::class, 'restore'])->middleware('auth')->name('posts.restore');
Route::resource('/posts', PostController::class)->middleware('auth');

Route::get('/validateage/{age}' ,function (){
    return "Age is valid";
})->middleware("check.age");
