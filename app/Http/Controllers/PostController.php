<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use App\Models\User;

class PostController extends Controller
{
    // --- OLD SESSION DATA (Commented Out) ---
    /*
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
    */

   public function index()
{
    $posts = Post::paginate(6);
    $pageTitle = "All Articles"; // Extra data

    // Pass as many arguments as you need inside the array
    return view('posts.index', [
        'posts' => $posts,
        'title' => $pageTitle
    ]);
}

    public function create()
    {
        $users = User::all();
      return view('posts.create', compact('users'));
    }

    public function store(StorePostRequest $request)
    {
        // Find or create user by the author name provided
        $authorName = $request->input('author');
        $user = User::firstOrCreate(
            ['name' => $authorName],
            ['email' => strtolower(str_replace(' ', '.', $authorName)) . '@example.com', 'password' => bcrypt('secret')]
        );

        Post::create([
            'title'   => $request->input('title'),
            'body'    => $request->input('body'),
            'author'  => $authorName,
            'user_id' => $user->id,
        ]);

        return redirect('/posts');
    }

    public function show($id)
    {
        // NEW ORM CODE - eager load user relationship
        $post = Post::with('user')->findOrFail($id);

        return view('posts.show', ['data' => $post]);
    }

    public function edit($id)
    {
        // NEW ORM CODE
        $post = Post::with('user')->findOrFail($id);

        return view('posts.edit', ['data' => $post, 'id' => $id]);
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $post->update([
            'title'  => $request->input('title'),
            'body'   => $request->input('body'),
            'author' => $request->input('author'),
        ]);

        return redirect('/posts');
    }
    public function restore($id)
{
    $post = Post::onlyTrashed()->findOrFail($id);
    $post->restore();

    return redirect('/posts')->with('success', 'Post restored successfully');
}
public function trash()
{
    $posts = Post::onlyTrashed()->get();

    return view('posts.trash', compact('posts'));
}
    public function destroy($id)
    {
        // OLD CODE
        /*
        $allPosts = $this->getPosts();
        $filteredPosts = array_filter($allPosts, function ($post) use ($id) {
            return $post['id'] != (int) $id;
        });
        session(['posts' => array_values($filteredPosts)]);
        */

        // NEW ORM CODE
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect('/posts');
    }

    public function delete($id)
{
    $post = Post::findOrFail($id);

    return view('posts.destroy', compact('post'));
}
}
