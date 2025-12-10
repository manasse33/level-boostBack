<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
class OrderController extends Controller
{
    public function index(Request $request) {
        $orders = Order::with(['user', 'profile', 'package'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(20);
        
        return response()->json($orders);
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'profile_id' => 'required|exists:profiles,id',
            'package_id' => 'required|exists:packages,id',
            'add_ons' => 'nullable|array',
            'notes' => 'nullable|string',
        ]);

        $package = Package::findOrFail($validated['package_id']);
        $totalAmount = $package->price;

        // Calculer les add-ons
        if (!empty($validated['add_ons'])) {
            // Logique de calcul des add-ons
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'profile_id' => $validated['profile_id'],
            'package_id' => $validated['package_id'],
            'order_number' => 'LB-' . strtoupper(uniqid()),
            'total_amount' => $totalAmount,
            'add_ons' => $validated['add_ons'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);

        return response()->json($order, 201);
    }

    public function show(Order $order) {
        $order->load(['user', 'profile', 'package', 'deliverables', 'reports']);
        return response()->json($order);
    }

    public function updateStatus(Request $request, Order $order) {
        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        $order->update(['status' => $validated['status']]);

        if ($validated['status'] === 'in_progress' && !$order->started_at) {
            $order->update(['started_at' => now()]);
        }

        if ($validated['status'] === 'completed' && !$order->completed_at) {
            $order->update(['completed_at' => now()]);
        }

        return response()->json($order);
    }
}