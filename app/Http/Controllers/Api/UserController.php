<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
   public function index()
{
    $users = User::paginate(10);

    return UserResource::collection($users);
}
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
User::create([
    'name' => $request->name,
    'email' => $request->email,
    'password' => Hash::make($request->password),
]);
return "Post has been stored successfully";
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
       $post=User::find($id);
       return new UserResource($post);
    }

 

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->save();
      
        return "Post has been updated successfully";
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
       User::destroy($id);
        return "Post has been deleted successfully";
    }
}
