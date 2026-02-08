<tr class="hover:bg-gray-50 border-b transition-colors duration-1000" id="order-row-{{ $order->id }}">
    <td class="p-3">#{{ $order->id }}</td>
    <td class="p-3 font-bold">Meja {{ $order->table->table_number }}</td>
    <td class="p-3">{{ $order->customer_name }}</td>
    <td class="p-3">Rp {{ number_format($order->total_price) }}</td>
    <td class="p-3">
        @if($order->payment_method == 'qris')
            <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2.5 py-0.5 rounded-full border border-blue-200">QRIS</span>
        @else
            <span class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-0.5 rounded-full border border-green-200">Tunai</span>
        @endif
    </td>
    <td class="p-3">
        @if($order->order_type == 'take_away')
            <span class="bg-orange-100 text-orange-800 text-xs font-bold px-2.5 py-0.5 rounded-full border border-orange-200">Take Away</span>
        @else
            <span class="bg-purple-100 text-purple-800 text-xs font-bold px-2.5 py-0.5 rounded-full border border-purple-200">Dine In</span>
        @endif
    </td>
    <td class="p-3">
        @if($order->payment_status == 'paid')
            <span class="bg-green-100 text-green-800 text-xs font-bold px-2.5 py-0.5 rounded-full border border-green-200">Selesai / Lunas</span>
        @elseif($order->payment_status == 'cancelled')
            <span class="bg-red-100 text-red-800 text-xs font-bold px-2.5 py-0.5 rounded-full border border-red-200">Dibatalkan</span>
        @else
            <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-2.5 py-0.5 rounded-full border border-yellow-200">Menunggu Konfirmasi</span>
        @endif
    </td>
    <td class="p-3 text-sm text-gray-500">{{ $order->created_at->diffForHumans() }}</td>
    <td class="p-3 flex items-center gap-2">
        <a href="{{ route('admin.orders.show', $order->id) }}" class="bg-blue-600 text-white px-2 py-1 md:px-3 rounded text-xs md:text-sm hover:bg-blue-700 transition flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3 h-3 md:w-4 md:h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span class="hidden md:inline">Lihat Detail</span>
        </a>
        
        @if($order->payment_status == 'pending')
            <button onclick="confirmPayment('{{ $order->id }}', '{{ $order->customer_name }}', '{{ $order->payment_method }}')" class="bg-green-600 text-white px-2 py-1 md:px-3 rounded text-xs md:text-sm hover:bg-green-700 transition flex items-center gap-1">
                 <span class="md:hidden">✓</span>
                 <span class="hidden md:inline">✓ Confirm Pay</span>
            </button>
            <form id="form-pay-{{ $order->id }}" action="{{ route('admin.orders.update', $order->id) }}" method="POST" style="display: none;">
                @csrf
                @method('PUT')
                <input type="hidden" name="payment_status" value="paid">
            </form>
            
            <button onclick="cancelOrder('{{ $order->id }}', '{{ $order->customer_name }}')" class="bg-red-600 text-white px-2 py-1 md:px-3 rounded text-xs md:text-sm hover:bg-red-700 transition flex items-center gap-1">
                <span class="md:hidden">✕</span>
                <span class="hidden md:inline">✕ Cancel</span>
            </button>
            <form id="form-cancel-{{ $order->id }}" action="{{ route('admin.orders.update', $order->id) }}" method="POST" style="display: none;">
                @csrf
                @method('PUT')
                <input type="hidden" name="payment_status" value="cancelled">
            </form>
        @endif
    </td>
</tr>
