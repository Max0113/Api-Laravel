<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function index()
    {
        return Post::all();
    }

    public function store(Request $request)
    {
        $valide = $request->validate([
            'Name' => 'required|max:255',
            'Body'  => 'required'
        ]);

        return $request->user()->post()->create($valide);
    }

    public function show(Post $post)
    {
        return $post;
    }

    public function update(Request $request, Post $post)
    {
        Gate::authorize('modify', $post);
        $valide = $request->validate([
            'Name' => 'required|max:255',
            'Body'  => 'required'
        ]);

        $post->update($valide);

        return $post;
    }

    public function destroy(Post $post)
    {
        Gate::authorize('modify', $post);
        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully'
        ]);
    }
}