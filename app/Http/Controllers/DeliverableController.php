<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
class DeliverableController extends Controller
{
    public function index(Request $request, Order $order) {
        $deliverables = Deliverable::where('order_id', $order->id)
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->get();

        return response()->json($deliverables);
    }

    public function store(Request $request, Order $order) {
        $validated = $request->validate([
            'type' => 'required|in:visual,video,photo,report,other',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file_path' => 'nullable|string',
            'file_url' => 'nullable|url',
            'notes' => 'nullable|string',
        ]);

        $validated['order_id'] = $order->id;
        $validated['status'] = 'pending';

        $deliverable = Deliverable::create($validated);

        return response()->json($deliverable, 201);
    }

    public function deliver(Deliverable $deliverable) {
        $deliverable->update([
            'status' => 'delivered',
            'delivered_at' => now(),
        ]);

        return response()->json($deliverable);
    }

    public function approve(Deliverable $deliverable) {
        $deliverable->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        return response()->json($deliverable);
    }

    public function reject(Request $request, Deliverable $deliverable) {
        $validated = $request->validate([
            'notes' => 'required|string',
        ]);

        $deliverable->update([
            'status' => 'rejected',
            'notes' => $validated['notes'],
        ]);

        return response()->json($deliverable);
    }
}

