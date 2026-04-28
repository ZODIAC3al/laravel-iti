<?php

use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Post;

$posts = [
    ['id'=>1,'title' => 'My First Post', 'author' => 'James', 'content' => 'Learning Laravel is fun!'],
    ['id'=>2,'title' => 'PHP 8.5 Updates', 'author' => 'Sarah', 'content' => 'The new features are great.'],
    ['id'=>3,'title' => 'Blade Templating', 'author' => 'James', 'content' => 'Loops make things easy.']
];

Route::get('/', function () {
    return view('welcome');
});

Route::controller(PostController::class)->group(function () {
Route::get('/posts', [PostController::class, 'index']);
});

Route::controller(PostController::class)->group(function () {
    Route::get('/posts/create', 'create');
});

Route::controller(PostController::class)->group(function () {
    Route::post('/posts', 'store');
});


Route::get('/posts/trash', [PostController::class, 'trash']);
Route::get('/posts/delete/{id}', function ($id) {
    $post = Post::findOrFail($id);

    return view('posts.destroy', compact('post'));
});
Route::controller(PostController::class)->group(function () {
    Route::get('/posts/{id}', 'show');
});
Route::controller(PostController::class)->group(function () {
    Route::get('/posts/{id}/edit', 'edit');
});

Route::controller(PostController::class)->group(function () {
    Route::put('/posts/{id}', 'update');
});

Route::controller(PostController::class)->group(function () {
    Route::delete('/posts/{id}', 'destroy');
    });

Route::post('/posts/{id}/restore', [PostController::class, 'restore']);

