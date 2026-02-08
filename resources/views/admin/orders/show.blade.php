@extends('layouts.admin')

@section('title', 'Order #' . $order->id)

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-4">
        <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:underline">← Back to Orders</a>
    </div>

    <div class="bg-white p-6 rounded shadow mb-6">
        <div class="flex justify-between items-start border-b pb-4 mb-4">
            <div>
                <h2 class="text-xl font-bold flex items-center gap-2">
                    Table {{ $order->table->table_number }}
                    @if($order->order_type == 'take_away')
                        <span class="bg-orange-100 text-orange-800 text-xs font-bold px-2 py-1 rounded-full border border-orange-200">Take Away</span>
                    @else
                        <span class="bg-purple-100 text-purple-800 text-xs font-bold px-2 py-1 rounded-full border border-purple-200">Dine In</span>
                    @endif
                </h2>
                <p class="text-gray-600">Customer: {{ $order->customer_name }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">{{ $order->created_at->format('d M Y H:i') }}</p>
                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST" class="mt-2">
                    @csrf
                    @method('PUT')
                    @if($order->payment_status == 'pending')
                        <button name="payment_status" value="paid" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                            Mark as Paid
                        </button>
                    @else
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded border border-green-300">Paid</span>
                    @endif
                </form>
            </div>
        </div>

        <h3 class="font-bold mb-3">Order Items</h3>
        <table class="w-full mb-4">
            <thead>
                <tr class="text-left text-gray-500 text-sm border-b">
                    <th class="pb-2">Menu</th>
                    <th class="pb-2 text-center">Qty</th>
                    <th class="pb-2 text-right">Price</th>
                    <th class="pb-2 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->details as $detail)
                <tr class="border-b">
                    <td class="py-2">
                        <div class="font-semibold">{{ $detail->menu->name }}</div>
                        @if($detail->note)
                            <div class="text-xs text-gray-500 italic">Note: {{ $detail->note }}</div>
                        @endif
                    </td>
                    <td class="py-2 text-center">{{ $detail->quantity }}</td>
                    <td class="py-2 text-right">Rp {{ number_format($detail->price) }}</td>
                    <td class="py-2 text-right">Rp {{ number_format($detail->quantity * $detail->price) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="pt-4 text-right font-bold text-lg">Total Amount</td>
                    <td class="pt-4 text-right font-bold text-lg text-blue-600">Rp {{ number_format($order->total_price) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
