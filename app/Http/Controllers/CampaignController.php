<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
class CampaignController extends Controller
{
    public function index(Request $request) {
        $campaigns = Campaign::with(['profile', 'order'])
            ->when($request->profile_id, fn($q) => $q->where('profile_id', $request->profile_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(20);

        return response()->json($campaigns);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'profile_id' => 'required|exists:profiles,id',
            'order_id' => 'nullable|exists:orders,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:awareness,engagement,conversion,traffic',
            'budget' => 'required|numeric|min:0',
            'platform' => 'required|array',
            'targeting' => 'nullable|array',
            'started_at' => 'nullable|date',
            'ended_at' => 'nullable|date|after:started_at',
        ]);

        $validated['status'] = 'draft';
        $validated['spent'] = 0;

        $campaign = Campaign::create($validated);

        return response()->json($campaign, 201);
    }

    public function show(Campaign $campaign) {
        $campaign->load(['profile', 'order']);
        return response()->json($campaign);
    }

    public function updateMetrics(Request $request, Campaign $campaign) {
        $validated = $request->validate([
            'spent' => 'sometimes|numeric|min:0|max:' . $campaign->budget,
            'metrics' => 'sometimes|array',
        ]);

        $campaign->update($validated);

        return response()->json($campaign);
    }

    public function start(Campaign $campaign) {
        $campaign->update([
            'status' => 'active',
            'started_at' => now(),
        ]);

        return response()->json($campaign);
    }

    public function pause(Campaign $campaign) {
        $campaign->update(['status' => 'paused']);
        return response()->json($campaign);
    }

    public function complete(Campaign $campaign) {
        $campaign->update([
            'status' => 'completed',
            'ended_at' => now(),
        ]);

        return response()->json($campaign);
    }
}
