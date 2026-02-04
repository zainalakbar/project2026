@extends('layouts.admin')

@section('title', 'Order Monitoring')

@section('content')
<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3 border-b">ID</th>
                <th class="p-3 border-b">Table</th>
                <th class="p-3 border-b">Customer</th>
                <th class="p-3 border-b">Total</th>
                <th class="p-3 border-b">Status</th>
                <th class="p-3 border-b">Time</th>
                <th class="p-3 border-b">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr class="hover:bg-gray-50 border-b">
                <td class="p-3">#{{ $order->id }}</td>
                <td class="p-3 font-bold">Table {{ $order->table->table_number }}</td>
                <td class="p-3">{{ $order->customer_name }}</td>
                <td class="p-3">Rp {{ number_format($order->total_price) }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 rounded text-xs text-white {{ $order->payment_status == 'paid' ? 'bg-green-500' : 'bg-yellow-500' }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </td>
                <td class="p-3 text-sm text-gray-500">{{ $order->created_at->diffForHumans() }}</td>
                <td class="p-3">
                    <a href="{{ route('admin.orders.show', $order->id) }}" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
