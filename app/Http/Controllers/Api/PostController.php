<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostRecource;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts= Post::all();
        return response()->json([
            'message' => 'ok',
            'data' =>PostRecource::collection($posts)
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $post = Post::create($request->all());
        return response()->json([
            'message' => 'Post created successfully',
            'data' =>$post
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::find($id);
        if(!$post){
            return response()->json([
                'message' => 'Post not found',
            ], 404);
        }
        return response()->json([
            'message' => 'Post retrieved successfully',
            'data' =>PostRecource::make($post)
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $post = Post::find($id);

    if (!$post) {
        return response()->json([
            'message' => 'Post not found',
        ], 404);
    }

    // check if the authenticated user is the owner
    if (auth()->id() !== $post->user_id) {
        return response()->json([
            'message' => 'You are not authorized to update this post',
        ], 403);
    }

    $post->update($request->all());

    return response()->json([
        'message' => 'Post updated successfully',
        'data' => $post
    ], 200);
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $post = Post::find($id);

    if (!$post) {
        return response()->json([
            'message' => 'Post not found',
        ], 404);
    }

    // check if the authenticated user is the owner
    if (auth()->id() !== $post->user_id) {
        return response()->json([
            'message' => 'You are not authorized to delete this post',
        ], 403);
    }

    $post->delete();

    return response()->json([
        'message' => 'Post deleted successfully',
    ], 200);
    }
}
