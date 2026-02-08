@extends('layouts.admin')

@section('title', 'Order Monitoring')

@section('content')
<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[800px]">
        <thead class="bg-gray-100">
            <tr>
            <tr>
                <th class="p-3 border-b">ID</th>
                <th class="p-3 border-b">Nomor Meja</th>
                <th class="p-3 border-b">Nama Pelanggan</th>
                <th class="p-3 border-b">Total Harga</th>
                <th class="p-3 border-b">Metode</th>
                <th class="p-3 border-b">Tipe</th>
                <th class="p-3 border-b">Status</th>
                <th class="p-3 border-b">Waktu</th>
                <th class="p-3 border-b">Aksi</th>
            </tr>
        </thead>
        <tbody id="orders-table-body">
            @foreach($orders as $order)
                @include('admin.orders.partials.row', ['order' => $order])
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<script>
    function confirmPayment(orderId, customerName, paymentMethod) {
        let methodText = paymentMethod === 'qris' ? 'QRIS' : 'Tunai';
        Swal.fire({
            title: 'Confirm Payment?',
            html: `Confirm payment of <b>${methodText}</b> for Order #${orderId}<br>Customer: ${customerName}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10B981', // Green
            cancelButtonColor: '#6B7280', // Gray
            confirmButtonText: 'Yes, Confirm!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`form-pay-${orderId}`).submit();
            }
        });
    }

    function cancelOrder(orderId, customerName) {
        Swal.fire({
            title: 'Cancel Order?',
            text: `Are you sure you want to CANCEL Order #${orderId} (${customerName})? This action cannot be undone.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#EF4444', // Red
            cancelButtonColor: '#6B7280', // Gray
            confirmButtonText: 'Yes, Cancel Order',
            cancelButtonText: 'Back'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`form-cancel-${orderId}`).submit();
            }
        });
    }
    // Real-time updates logic
    let lastId = {{ $orders->max('id') ?? 0 }};

    function checkNewOrders() {
        fetch(`{{ route('admin.orders.check_new') }}?last_id=${lastId}`)
            .then(response => response.json())
            .then(data => {
                if (data.html) {
                    // Prepend new rows
                    const tableBody = document.getElementById('orders-table-body');
                    tableBody.insertAdjacentHTML('afterbegin', data.html);
                    
                    // Update lastId
                    lastId = data.last_id;

                    // Play Notification Sound
                    document.getElementById('notification-sound').play().catch(e => console.log('Audio play failed:', e));
                    
                    // Show Toast
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                    
                    Toast.fire({
                        icon: 'info',
                        title: 'Pesanan Baru Masuk!',
                        text: 'Silakan cek daftar pesanan.'
                    });

                    // Highlight new rows
                    const newRows = tableBody.querySelectorAll('tr:not(.highlighted)');
                    newRows.forEach(row => {
                        row.classList.add('bg-yellow-100', 'highlighted');
                        setTimeout(() => {
                            row.classList.remove('bg-yellow-100');
                        }, 5000);
                    });
                }
                
                // Update Sidebar Badge (if element exists)
                const badge = document.getElementById('pending-count-badge');
                if (badge) {
                     badge.innerText = data.pending_count;
                     if (data.pending_count > 0) {
                         badge.classList.remove('hidden');
                     } else {
                         badge.classList.add('hidden');
                     }
                }
            })
            .catch(error => console.error('Error fetching orders:', error));
    }

    // Poll every 5 seconds
    setInterval(checkNewOrders, 5000);
</script>
@endsection
