<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Attribute;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        $post->comments()->create([
            'content' => $request->input('content'),
            'user_id' => $request->post_creator 
        ]);

        return redirect()->route('posts.show', $slug)->with('success', 'Comment added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    protected function createdAt():Attribute
    {
    //      return new Attribute(
    //     get: fn ($value) => Carbon::parse($value)->format('Y-m-d H:i:s')
    // );
    return new Attribute(
        function ($value) {
            return Carbon::parse($value)->format('Y-m-d H:i:s');
        }
    );
    }
}
