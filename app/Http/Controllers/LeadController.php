<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
class LeadController extends Controller
{
    public function index(Request $request) {
        $leads = Lead::with('assignedTo')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->assigned_to, fn($q) => $q->where('assigned_to', $request->assigned_to))
            ->latest()
            ->paginate(20);

        return response()->json($leads);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'company' => 'nullable|string',
            'type' => 'required|in:artist,entrepreneur,startup,freelance,influencer,event,association,business',
            'source' => 'required|in:website,referral,social,email,event,other',
            'notes' => 'nullable|string',
            'metadata' => 'nullable|array',
        ]);

        $validated['status'] = 'new';
        $lead = Lead::create($validated);

        return response()->json($lead, 201);
    }

    public function show(Lead $lead) {
        $lead->load('assignedTo');
        return response()->json($lead);
    }

    public function update(Request $request, Lead $lead) {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email',
            'phone' => 'nullable|string',
            'company' => 'nullable|string',
            'status' => 'sometimes|in:new,contacted,qualified,proposal,negotiation,won,lost',
            'notes' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        // Mise à jour des timestamps selon le statut
        if (isset($validated['status'])) {
            if ($validated['status'] === 'contacted' && !$lead->contacted_at) {
                $validated['contacted_at'] = now();
            }
            if ($validated['status'] === 'qualified' && !$lead->qualified_at) {
                $validated['qualified_at'] = now();
            }
            if ($validated['status'] === 'won' && !$lead->converted_at) {
                $validated['converted_at'] = now();
            }
        }

        $lead->update($validated);

        return response()->json($lead);
    }

    public function assign(Request $request, Lead $lead) {
        $validated = $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        $lead->update($validated);

        return response()->json($lead);
    }

    public function stats() {
        $stats = [
            'total' => Lead::count(),
            'new' => Lead::where('status', 'new')->count(),
            'contacted' => Lead::where('status', 'contacted')->count(),
            'qualified' => Lead::where('status', 'qualified')->count(),
            'won' => Lead::where('status', 'won')->count(),
            'lost' => Lead::where('status', 'lost')->count(),
            'conversion_rate' => Lead::where('status', 'won')->count() / max(Lead::count(), 1) * 100,
        ];

        return response()->json($stats);
    }
}
