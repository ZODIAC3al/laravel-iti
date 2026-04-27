<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public $posts = [
        ['id' => 1, 'title' => 'My First Post', 'author' => 'James', 'content' => 'Learning Laravel is fun!'],
        ['id' => 2, 'title' => 'PHP 8.5 Updates', 'author' => 'Sarah', 'content' => 'The new features are great.'],
        ['id' => 3, 'title' => 'Blade Templating', 'author' => 'James', 'content' => 'Loops make things easy.']
    ];

    private function getPosts()
    {
        if (!session()->has('posts')) {
            session(['posts' => $this->posts]);
        }
        return session('posts');
    }

    public function index()
    {
        $posts = $this->getPosts();
        return view('posts.index', ['posts' => $posts]);
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $allPosts = $this->getPosts();

        $newPost = [
            'id' => count($allPosts) + 1,
            'title' => $request->input('title'),
            'author' => $request->input('author'),
            'content' => $request->input('content'),
        ];

        $allPosts[] = $newPost;
        session(['posts' => $allPosts]);

        return redirect('/posts');
    }

    public function show($id)
    {
        $allPosts = $this->getPosts();
        $data = collect($allPosts)->firstWhere('id', (int) $id);
        return view('posts.show', ['data' => $data]);
    }

    public function edit($id)
    {
        $allPosts = $this->getPosts();
        $data = collect($allPosts)->firstWhere('id', (int) $id);
        return view('posts.edit', ['data' => $data, 'id' => $id]);
    }

    public function update(Request $request, $id)
    {
        $allPosts = $this->getPosts();

        foreach ($allPosts as &$post) {
            if ($post['id'] == (int) $id) {
                $post['title'] = $request->input('title');
                $post['author'] = $request->input('author');
                $post['content'] = $request->input('content');
            }
        }

        session(['posts' => $allPosts]);
        return redirect('/posts');
    }

    public function destroy($id)
    {
        $allPosts = $this->getPosts();
        $filteredPosts = array_filter($allPosts, function ($post) use ($id) {
            return $post['id'] != (int) $id;
        });

        session(['posts' => array_values($filteredPosts)]);
        return redirect('/posts');
    }
}

