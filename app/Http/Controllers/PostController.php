<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
class PostController extends Controller
{
    public function index(Request $request) {
        $posts = Post::with(['profile', 'user'])
            ->when($request->profile_id, fn($q) => $q->where('profile_id', $request->profile_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->latest('published_at')
            ->paginate(20);

        return response()->json($posts);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'profile_id' => 'required|exists:profiles,id',
            'type' => 'required|in:image,video,carousel,story,article',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'media' => 'nullable|array',
            'platform' => 'nullable|array',
            'scheduled_at' => 'nullable|date',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['status'] = $request->scheduled_at ? 'scheduled' : 'draft';

        $post = Post::create($validated);

        return response()->json($post, 201);
    }

    public function show(Post $post) {
        $post->load(['profile', 'user']);
        return response()->json($post);
    }

    public function publish(Post $post) {
        $post->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return response()->json($post);
    }

    public function updateMetrics(Request $request, Post $post) {
        $validated = $request->validate([
            'views_count' => 'sometimes|integer|min:0',
            'likes_count' => 'sometimes|integer|min:0',
            'shares_count' => 'sometimes|integer|min:0',
            'engagement_data' => 'sometimes|array',
        ]);

        $post->update($validated);

        return response()->json($post);
    }
}
