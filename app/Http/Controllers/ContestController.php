<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contest;
use App\Models\ContestParticipant;
class ContestController extends Controller
{
    public function index(Request $request) {
        $contests = Contest::when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->withCount('participants')
            ->latest()
            ->paginate(20);

        return response()->json($contests);
    }

    public function show($slug) {
        $contest = Contest::where('slug', $slug)
            ->with(['participants' => fn($q) => $q->with('user', 'profile')->latest()])
            ->firstOrFail();

        return response()->json($contest);
    }

    public function participate(Request $request, Contest $contest) {
        $validated = $request->validate([
            'profile_id' => 'nullable|exists:profiles,id',
            'submission_data' => 'required|array',
        ]);

        $participant = ContestParticipant::create([
            'contest_id' => $contest->id,
            'user_id' => auth()->id(),
            'profile_id' => $validated['profile_id'] ?? null,
            'submission_data' => $validated['submission_data'],
            'status' => 'pending',
        ]);

        $contest->increment('participation_count');

        return response()->json($participant, 201);
    }

    public function vote(Contest $contest, ContestParticipant $participant) {
        if (!$contest->voting_enabled) {
            return response()->json(['message' => 'Le vote est désactivé'], 400);
        }

        // Vérifier si l'utilisateur a déjà voté (logique à implémenter avec table pivot)
        
        $participant->increment('votes_count');

        return response()->json(['message' => 'Vote enregistré']);
    }
}
