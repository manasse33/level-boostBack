<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
class PackageController extends Controller
{
    public function index(Request $request) {
        $packages = Package::when($request->type, fn($q) => $q->where('type', $request->type))
            ->where('active', true)
            ->orderBy('price')
            ->get();

        return response()->json($packages);
    }

    public function show(Package $package) {
        return response()->json($package);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:flash,hebdo,decouverte,basique,standard,premium,elite,event,association,influencer,carte',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'features' => 'required|array',
            'duration_days' => 'required|integer|min:1',
            'posts_count' => 'nullable|integer|min:0',
            'stories_count' => 'nullable|integer|min:0',
            'video_included' => 'boolean',
            'photo_session_included' => 'boolean',
            'ad_budget_suggested' => 'nullable|numeric|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name'] . '-' . uniqid());
        $package = Package::create($validated);

        return response()->json($package, 201);
    }

    public function update(Request $request, Package $package) {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0',
            'description' => 'sometimes|string',
            'features' => 'sometimes|array',
            'active' => 'sometimes|boolean',
        ]);

        $package->update($validated);

        return response()->json($package);
    }
}