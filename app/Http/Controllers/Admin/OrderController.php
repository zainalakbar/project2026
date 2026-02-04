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
        
        // Update payment status or order status to 'paid' / 'completed'
        if ($request->has('payment_status')) {
            $order->update(['payment_status' => $request->payment_status]);
        }

        return back()->with('success', 'Order status updated');
    }
}
