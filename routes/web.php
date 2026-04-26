<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

$posts = [
    ['id'=>1,'title' => 'My First Post', 'author' => 'James', 'content' => 'Learning Laravel is fun!'],
    ['id'=>2,'title' => 'PHP 8.5 Updates', 'author' => 'Sarah', 'content' => 'The new features are great.'],
    ['id'=>3,'title' => 'Blade Templating', 'author' => 'James', 'content' => 'Loops make things easy.']
];

Route::get('/', function () {
    return view('welcome');
});

Route::get('/posts', function () use ($posts) {
    if (!session()->has('posts')) {
        session(['posts' => $posts]);
    }
    $myPosts = session('posts');
    return view('posts.index', ['posts' => $myPosts]);
});


Route::get('/posts/create', function () {
    return view('posts.create'); 
});


Route::post('/posts', function (Request $request) {
    $allPosts = session('posts', []);
    
    $newPost = [
        'id' => count($allPosts) + 1, 
        'title' => $request->input('title'),
        'author' => $request->input('author'),
        'content' => $request->input('content'),
    ];

    $allPosts[] = $newPost;
    session(['posts' => $allPosts]);
    
    return redirect('/posts');
});

Route::get('/posts/update/{id}', function ($id) {
    $allPosts = session('posts', []);
    $data = collect($allPosts)->firstWhere('id', (int) $id);
    return view('posts.update', ['data' => $data, 'id' => $id]);
});

Route::put('/posts/{id}', function (Request $request, $id) {
   $allPosts = session('posts', []);

   foreach ($allPosts as &$post) { 
        if ($post['id'] == (int) $id) {
            $post['title'] = $request->input('title');
            $post['author'] = $request->input('author');
            $post['content'] = $request->input('content');
        }
    }
    
    session(['posts' => $allPosts]);
    return redirect('/posts');
});


Route::get('/posts/{id}', function ($id) {
    $allPosts = session('posts', []);
    $data = collect($allPosts)->firstWhere('id', (int) $id);

    return view('posts.show', ['data' => $data]);
});
Route::get('/posts/delete/{id}', function ($id) {
    $allPosts = session('posts', []);
    $data = collect($allPosts)->firstWhere('id', (int) $id);
    return view('posts.destroy', [
        'data' => $data, 
        'id' => $id 
    ]);
});
Route::delete('/posts/{id}', function ($id) {
   $allPosts = session('posts', []);
    $filteredPosts = array_filter($allPosts, function ($post) use ($id) {
        return $post['id'] != (int) $id;
    });
session(['posts' => $filteredPosts]);
    return redirect('/posts');
});