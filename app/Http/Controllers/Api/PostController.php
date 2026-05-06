<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $posts = Post::paginate(10);

       return PostResource::collection($posts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
Post::create([
    'title' => $request->title,
    'body' => $request->body,
    'author' => $request->author,
    'user_id' => $request->user_id,
]);
return "Post has been stored successfully";
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
       $post=Post::find($id);
       return new PostResource($post);
    }

 

    /**
     * Update the specified resource in storage.
     */
   public function update(StorePostRequest $request, $id)
{
    $post = Post::findOrFail($id);

    $post->update([
        'title' => $request->title,
        'body' => $request->body,
        'user_id' => $request->user_id,
        'author' => $request->author,
    ]);

    return "Post has been updated successfully";
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $post = Post::destroy($id);
        return "Post has been deleted successfully";
    }
}
