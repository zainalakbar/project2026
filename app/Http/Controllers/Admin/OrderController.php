<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = \App\Models\Order::with(['table', 'details.menu'])->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(string $id)
    {
        $order = \App\Models\Order::with(['table', 'details.menu'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, string $id)
    {
        $order = \App\Models\Order::findOrFail($id);
        
        $request->validate([
            'payment_status' => 'required|in:pending,paid,cancelled'
        ]);

        $order->update(['payment_status' => $request->payment_status]);

        return back()->with('success', "Order #{$order->id} status updated to " . ucfirst($request->payment_status));
    }

    public function checkNewOrders(Request $request)
    {
        $lastId = $request->input('last_id', 0);
        
        // Get new orders since last_id
        $newOrders = \App\Models\Order::with('table')
            ->where('id', '>', $lastId)
            ->latest()
            ->get();
            
        $html = '';
        foreach ($newOrders as $order) {
            $html .= view('admin.orders.partials.row', compact('order'))->render();
        }
        
        // Get total pending count
        $pendingCount = \App\Models\Order::where('payment_status', 'pending')->count();
        
        return response()->json([
            'html' => $html,
            'last_id' => $newOrders->first()->id ?? $lastId,
            'pending_count' => $pendingCount
        ]);
    }
}
