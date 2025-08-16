<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use function PHPUnit\Framework\returnArgument;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $posts = [
            ['id' => 1, 'title' => 'Learn PHP', 'description' => 'Basic PHP', 'post_creator' => 'Ahmed', 'created_at' => '2025-08-01'],
            ['id' => 2, 'title' => 'Learn Laravel', 'description' => 'Laravel basics', 'post_creator' => 'Mona', 'created_at' => '2025-08-05'],
            ['id' => 3, 'title' => 'Vue.js Intro', 'description' => 'Design Patterns', 'post_creator' => 'Ali', 'created_at' => '2025-08-10']
        ];
        return view('posts.index', ['posts'=> $posts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $creators = ['Ahmed', 'Mona', 'Ali', 'Sara'];
        return view('posts.create', compact('creators'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $posts = [
            ['id' => 1, 'title' => 'Learn PHP', 'description' => 'Basic PHP', 'post_creator' => 'Ahmed', 'created_at' => '2025-08-01'],
            ['id' => 2, 'title' => 'Learn Laravel', 'description' => 'Laravel basics', 'post_creator' => 'Mona', 'created_at' => '2025-08-05'],
            ['id' => 3, 'title' => 'Vue.js Intro', 'description' => 'Design Patterns', 'post_creator' => 'Ali', 'created_at' => '2025-08-10']
        ];

        $newId = count($posts) + 1;

        $newPost = [
            'id' => $newId,
            'title' => $request->title,
            'description' => $request->description,
            'created_at' => '2025-08-01',
            'post_creator' => $request->post_creator
        ];

        $posts[] = $newPost;
        return view('posts.index', ['posts'=> $posts]);

        // return redirect()->route('posts.index')->with('success', 'Post Created!');
        // return view('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         $posts = [
            ['id' => 1, 'title' => 'Learn PHP', 'description' => 'Basic PHP', 'post_creator' => 'Ahmed', 'created_at' => '2025-08-01'],
            ['id' => 2, 'title' => 'Learn Laravel', 'description' => 'Laravel basics', 'post_creator' => 'Mona', 'created_at' => '2025-08-05'],
            ['id' => 3, 'title' => 'Vue.js Intro', 'description' => 'Design Patterns', 'post_creator' => 'Ali', 'created_at' => '2025-08-10']
        ];

        foreach($posts as $post){
            if($post['id']== $id){
                return view('posts.show', compact('post'));
            }
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $posts = [
            ['id' => 1, 'title' => 'Learn PHP', 'description' => 'Basic PHP', 'post_creator' => 'Ahmed', 'created_at' => '2025-08-01'],
            ['id' => 2, 'title' => 'Learn Laravel', 'description' => 'Laravel basics', 'post_creator' => 'Mona', 'created_at' => '2025-08-05'],
            ['id' => 3, 'title' => 'Vue.js Intro', 'description' => 'Design Patterns', 'post_creator' => 'Ali', 'created_at' => '2025-08-10']
        ];
        $creators = ['Ahmed', 'Mona', 'Ali', 'Sara'];

        foreach($posts as $post){
            if($post['id']== $id){
                return view('posts.edit', compact('post', 'creators'));
            }
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $posts = [
            ['id' => 1, 'title' => 'Learn PHP', 'description' => 'Basic PHP', 'post_creator' => 'Ahmed', 'created_at' => '2025-08-01'],
            ['id' => 2, 'title' => 'Learn Laravel', 'description' => 'Laravel basics', 'post_creator' => 'Mona', 'created_at' => '2025-08-05'],
            ['id' => 3, 'title' => 'Vue.js Intro', 'description' => 'Design Patterns', 'post_creator' => 'Ali', 'created_at' => '2025-08-10']
        ];
        foreach ($posts as &$post) {
            if ($post['id'] == $id) {
                $post['title'] = $request->title;
                $post['description'] = $request->description;
                break;
            }
        }
        return view('posts.index', ['posts'=> $posts]);
             
        // return redirect()->route('posts.index')->with('success', 'Post Updated!');
        // return $request;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $posts = [
            ['id' => 1, 'title' => 'Learn PHP', 'description' => 'Basic PHP', 'post_creator' => 'Ahmed', 'created_at' => '2025-08-01'],
            ['id' => 2, 'title' => 'Learn Laravel', 'description' => 'Laravel basics', 'post_creator' => 'Mona', 'created_at' => '2025-08-05'],
            ['id' => 3, 'title' => 'Vue.js Intro', 'description' => 'Design Patterns', 'post_creator' => 'Ali', 'created_at' => '2025-08-10']
        ];
        $posts = array_filter($posts, function ($post) use ($id) {
            return $post['id'] != $id;
        });
        // return redirect()->route('posts.index')->with('success', 'Post Deleted');
        return view('posts.index', ['posts'=> $posts]);
    }
}
