@extends('layouts.admin')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="mb-6">
    <!-- Filter Form & Print Button -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 mb-6 no-print">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="border rounded p-2 text-sm w-full">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                <div class="flex gap-2">
                    <input type="date" name="end_date" value="{{ $endDate }}" class="border rounded p-2 text-sm w-full">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">Filter</button>
                </div>
            </div>
        </form>
        <button onclick="window.print()" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900 flex items-center gap-2 text-sm">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
            </svg>
            Cetak PDF
        </button>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <!-- Total Income -->
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-green-500">
            <div class="text-gray-500 text-xs font-semibold uppercase">Total Pendapatan</div>
            <div class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalIncome) }}</div>
        </div>
        
        <!-- Total Orders -->
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-blue-500">
            <div class="text-gray-500 text-xs font-semibold uppercase">Jumlah Pesanan</div>
            <div class="text-2xl font-bold text-gray-800">{{ $totalOrders }}</div>
        </div>

        <!-- Cash -->
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-yellow-500">
            <div class="text-gray-500 text-xs font-semibold uppercase">Total Tunai</div>
            <div class="text-xl font-bold text-gray-800">Rp {{ number_format($totalCash) }}</div>
        </div>

        <!-- QRIS -->
        <div class="bg-white p-4 rounded-lg shadow border-l-4 border-purple-500">
            <div class="text-gray-500 text-xs font-semibold uppercase">Total QRIS</div>
            <div class="text-xl font-bold text-gray-800">Rp {{ number_format($totalQris) }}</div>
        </div>
    </div>

    <!-- Transaction Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4 border-b">
            <h3 class="font-bold text-lg">Detail Transaksi ({{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="p-3">Waktu</th>
                        <th class="p-3">Pelanggan</th>
                        <th class="p-3 w-1/3">Detail Pesanan</th>
                        <th class="p-3">Meja</th>
                        <th class="p-3">Metode</th>
                        <th class="p-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="p-3">{{ $order->created_at->format('H:i') }}</td>
                        <td class="p-3 font-medium">{{ $order->customer_name }}</td>
                        <td class="p-3">
                            <ul class="text-xs text-gray-600 space-y-1">
                                @foreach($order->details as $detail)
                                    <li>
                                        <span class="font-bold">{{ $detail->quantity }}x</span> {{ $detail->menu->name }}
                                        @if($detail->variant)
                                            <span class="text-[10px] text-gray-400">({{ ucfirst($detail->variant) }})</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="p-3">
                            Meja {{ $order->table->table_number ?? '-' }}
                            @if($order->order_type == 'take_away')
                                <div class="mt-1">
                                    <span class="bg-orange-100 text-orange-800 text-[10px] font-bold px-1.5 py-0.5 rounded border border-orange-200">Take Away</span>
                                </div>
                            @endif
                        </td>
                        <td class="p-3">
                            @if($order->payment_method == 'qris')
                                <span class="bg-purple-100 text-purple-700 px-2 py-0.5 rounded text-xs font-bold">QRIS</span>
                            @else
                                <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-xs font-bold">TUNAI</span>
                            @endif
                        </td>
                        <td class="p-3 text-right font-bold text-gray-800">Rp {{ number_format($order->total_price) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-400">Tidak ada data transaksi lunas pada rentang tanggal ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .no-print {
            display: none !important;
        }
        main, main * {
            visibility: visible;
        }
        main {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0;
            padding: 0;
        }
        .shadow {
            box-shadow: none !important;
        }
        .border-l-4 {
            border-left-width: 0 !important;
            border-bottom: 1px solid #ccc;
        }
    }
</style>
@endsection
