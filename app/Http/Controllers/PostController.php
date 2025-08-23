<?php

namespace App\Http\Controllers;

use Attribute;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Post;
use App\Models\User;
use App\Http\Requests\PostStoreRequest;
use Str;
class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //DB facade
        // $posts = DB::table('posts')->get();

        //Eloquant
        $posts = Post::simplePaginate(5);
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $creators = User::all(); 
        return view('posts.create', compact('creators'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostStoreRequest $request)
    {
        
        // DB::table('posts')->insert(
        //     [
        //     'title' => $request->title,
        //     'description' => $request->description,
        //     'created_at' => '2025-08-01',
        //     'posted_by' => $request->post_creator
        //     ]
        //     );

        //Eloquant
        // $post = new Post();
        // $post->title = $request->title;
        //  $post->description = $request->description;
        //  $post->posted_by = $request->post_creator;
        //  $post->save();

        $validated = $request->validated();

        $imagePath = null;
        $originalName = null;

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            $imagePath = $file->store('images/posts', 'public');

            $originalName = $file->getClientOriginalName();
        }
        //mass assignment
        Post::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'user_id' => $validated['user_id'],
            'image_path' => $imagePath,
            'original_image_name' => $originalName,
            'slug' => Str::slug($validated['title'], '-')
        ]);
    
        return redirect()->route('posts.index')->with('success', 'Post Created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        //DB facade
        // $post = Db::table('posts')->where('id', $id)->firstOrFail();

        //Eloquant
        $post = Post::where('slug', $slug)->firstOrFail();
        // if(!$post) {
        //     return "Post not found";
        // }
        $creators = User::all();
        $comments = $post->comments()->with('user')->get();
            return view('posts.show', compact('post', 'creators', 'comments'));
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
       $post = DB::table('posts')->where('id', $id)->firstOrFail();
       $creators = User::all();
        return view('posts.edit', compact('post', 'creators'));
       
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostStoreRequest $request, string $id)
    {
        //DB facade
        //  $posts = DB::table('posts')->where('id', $id)->update(
        //     [
        //         'title' => $request->title,
        //         'description' => $request->description,
        //         'posted_by' => $request->post_creator
        //     ]
        //  );

         //eloquant
        //  $post = Post::findOrFail($id);
        //  $post->title = $request->title;
        //  $post->description = $request->description;
        //  $post->user_id = $request->post_creator;
        //  $post->save();
        $post = Post::findOrFail($id);
        if($request->hasFile('image') && $post->image_path){
           // Delete the old image if it exists
            Storage::disk('public')->delete($post->image_path);    
        }


        $validated = $request->validated();
        $originalName = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $originalName = $file->getClientOriginalName();
        }
        Post::where('id',$id)->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'user_id' => $validated['user_id'],
            'image_path'=> $request->hasFile('image') ? $request->file('image')->store('images/posts', 'public') : $post->image_path,
            'original_image_name' => $originalName,
        ]);
                     
        return redirect()->route('posts.index')->with('success', 'Post Updated!');
        // return $request;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // DB::table('posts')->where('id', $id)->delete();

        Post::findOrFail($id)->delete();

        return redirect()->route('posts.index')->with('success', 'Post Deleted');
    }

    public function trashed(){
        $posts = Post::onlyTrashed()->get();
        return view('posts.trashed', compact('posts'));
    }

    public function restore($id){
        // $this->authorize('restore', Post::class);
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->restore();
        
        return redirect()->route('posts.index')->with('success', 'Post Restored');
    }

    public function forceDelete($id){
        $post = Post::onlyTrashed()->findOrFail($id);
        if($post->image_path && Storage::disk('public')->exists($post->image_path)){
            Storage::disk('public')->delete($post->image_path);
        }

        $post->forceDelete();
        $comments = $post->comments()->get();
        foreach ($comments as $comment)
            {
                $comment->forceDelete();
            }
        return redirect()->route('posts.index')->with('success', 'Post Permanently Deleted');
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
