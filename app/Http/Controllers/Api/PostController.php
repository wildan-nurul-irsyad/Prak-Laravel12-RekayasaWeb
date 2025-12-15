<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // GET /api/posts
    public function index()
    {
        $posts = Post::with('user')->get();

        return response()->json([
            'status' => 'success',
            'data' => $posts
        ]);
    }

    // GET /api/posts/{id}
    public function show($id)
    {
        $post = Post::with('user')->find($id);

        if (!$post) {
            return response()->json([
                'status' => 'error',
                'message' => 'Post not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $post
        ]);
    }

    // POST /api/posts
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer',
            'title'   => 'required|string|max:255',
            'content' => 'required'
        ]);

        $post = Post::create([
            'user_id' => $request->user_id,
            'title'   => $request->title,
            'content' => $request->content,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Post created successfully',
            'data' => $post
        ], 201);
    }

    // PUT /api/posts/{id}
    public function update(Request $request, $id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'status' => 'error',
                'message' => 'Post not found'
            ], 404);
        }

        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required'
        ]);

        $post->update([
            'title'   => $request->title,
            'content' => $request->content,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Post updated successfully',
            'data' => $post
        ]);
    }

    // DELETE /api/posts/{id}
    public function destroy($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'status' => 'error',
                'message' => 'Post not found'
            ], 404);
        }

        $post->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Post deleted successfully'
        ]);
    }
}
