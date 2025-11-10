<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;


class PostController extends Controller
{
     // Show all posts
    public function index()
    {
        $posts = Post::latest()->get();
        return view('admin.posts.index', compact('posts'));
    }

    // Show create form
    public function create()
    {
        return view('admin.posts.create');
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
    ]);

    $post = Post::create($validated);

    // Return JSON for AJAX
    if ($request->ajax()) {
        return response()->json([
            'message' => 'Post created successfully!',
            'post' => $post
        ], 201);
    }

    // Fallback for normal form
    return redirect()->route('posts.index')->with('success', 'Post created successfully.');
}


    // Show edit form
    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

public function update(Request $request, Post $post)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
    ]);

    $post->update($validated);

    if ($request->ajax()) {
        return response()->json(['message' => 'Post updated successfully!', 'post' => $post]);
    }

    return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
}

public function destroy(Request $request, Post $post)
{
    $post->delete();

    if ($request->ajax()) {
        return response()->json(['message' => 'Post deleted successfully.']);
    }

    return redirect()->route('posts.index')->with('success', 'Post deleted.');
}

}
