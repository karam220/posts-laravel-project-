<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $user_id = session('user_id');
        $posts = Post::where('user_id', $user_id)->get();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }
    
    public function store(Request $request)
    {
         $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' =>'nullable|string',
        ]);
        $data['user_id'] = session('user_id');
        Post::create($data);
        return redirect()->route('posts.index')->with('success', 'Post created successfully!');
    }
    
    public function show(Post $post)
    {
        $this->authorizeOwner($post);
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $this->authorizeOwner($post);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $this->authorizeOwner($post);
        $data = $request->validate([

            'title' => 'required|string|max:255',
            'body' =>'nullable|string',

        ]);
    $post->update($data);
    return redirect()->route('posts.index')->with('success', 'Post updated successfully!');    
    }

    public function destroy(Post $post)
    {
        $this->authorizeOwner($post);
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully!');
    }


    private function authorizeOwner(Post $post)
    {
        if ($post->user_id !== session('user_id')) {
            abort(403, 'Unauthorized action.');
        }
    }
}

