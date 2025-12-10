<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
class ProfileController extends Controller
{
    public function index(Request $request) {
        $profiles = Profile::with('user')
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->featured, fn($q) => $q->where('featured', true))
            ->where('status', 'active')
            ->latest()
            ->paginate(20);

        return response()->json($profiles);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'type' => 'required|in:artist,entrepreneur,startup,freelance,influencer,event,association,business',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'nullable|string',
            'website' => 'nullable|url',
            'social_links' => 'nullable|array',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['slug'] = Str::slug($validated['title'] . '-' . uniqid());
        $validated['status'] = 'draft';

        $profile = Profile::create($validated);

        return response()->json($profile, 201);
    }

    public function show($slug) {
        $profile = Profile::where('slug', $slug)
            ->with(['user', 'posts' => fn($q) => $q->where('status', 'published')->latest()->take(10)])
            ->firstOrFail();

        $profile->increment('views_count');

        return response()->json($profile);
    }

    public function update(Request $request, Profile $profile) {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'category' => 'nullable|string',
            'website' => 'nullable|url',
            'social_links' => 'nullable|array',
            'status' => 'sometimes|in:draft,active,paused,archived',
        ]);

        $profile->update($validated);

        return response()->json($profile);
    }
}