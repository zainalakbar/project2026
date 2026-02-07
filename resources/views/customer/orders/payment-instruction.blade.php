@extends('layouts.customer')

@section('content')
<div class="min-h-[80vh] flex flex-col items-center justify-center text-center py-10 animate__animated animate__fadeIn">
    
    {{-- Logo --}}
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-[#3E2723] tracking-wider">DI HATI MOE</h1>
        <p class="text-[#8D6E63] text-sm tracking-widest uppercase mt-1">Cafe & Resto</p>
    </div>

    <div class="bg-white p-8 rounded-[2rem] shadow-[0_8px_30px_rgba(62,39,35,0.08)] border border-[#F5EBE0] max-w-md w-full relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-[#D7CCC8] via-[#3E2723] to-[#D7CCC8]"></div>

        @if($order->payment_method == 'tunai')
            {{-- Content for Cash Payment --}}
            <div class="mb-6">
                <div class="w-24 h-24 bg-[#F1F8E9] rounded-full flex items-center justify-center mx-auto mb-4 border border-[#DCEDC8]">
                    <span class="text-5xl">💵</span>
                </div>
                <h2 class="text-2xl font-bold text-[#3E2723] mb-2">Pesanan Berhasil!</h2>
                <p class="text-[#5D4037] mb-6 leading-relaxed">
                    Silakan sebutkan <strong class="text-[#D84315]">Nomor Meja {{ $order->table->table_number ?? '...' }}</strong> dan lakukan pembayaran di kasir.
                </p>
                <div class="bg-[#F9F5F0] p-4 rounded-xl border border-[#EFEBE9]">
                    <p class="text-xs text-[#8D6E63] font-bold uppercase tracking-wider mb-1">Total Tagihan</p>
                    <p class="text-2xl font-extrabold text-[#3E2723]">Rp {{ number_format($order->total_price) }}</p>
                </div>
            </div>
        @elseif($order->payment_method == 'qris')
            {{-- Content for QRIS Payment --}}
            <div class="mb-6">
                <div class="w-24 h-24 bg-[#E3F2FD] rounded-full flex items-center justify-center mx-auto mb-4 border border-[#BBDEFB]">
                    <span class="text-5xl">📱</span>
                </div>
                <h2 class="text-2xl font-bold text-[#3E2723] mb-2">Scan QRIS</h2>
                <p class="text-[#5D4037] mb-4 text-sm">
                    Silakan scan QR Code di bawah ini dan tunjukkan bukti transfer kepada pelayan kami.
                </p>
                
                {{-- QR Code Placeholder --}}
                <div class="bg-white p-4 rounded-xl border-2 border-dashed border-[#BCAAA4] inline-block mb-4">
                     {{-- You can replace this with a real QR image later --}}
                    <div class="w-48 h-48 bg-[#EEEEEE] flex items-center justify-center text-[#9E9E9E] rounded">
                        <div class="text-center">
                            <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4h2v-4zM5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                            <span class="text-xs font-bold">QR CODE AREA</span>
                        </div>
                    </div>
                </div>

                <div class="bg-[#F9F5F0] p-4 rounded-xl border border-[#EFEBE9]">
                    <p class="text-xs text-[#8D6E63] font-bold uppercase tracking-wider mb-1">Total Tagihan</p>
                    <p class="text-2xl font-extrabold text-[#3E2723]">Rp {{ number_format($order->total_price) }}</p>
                </div>
            </div>
        @endif

        {{-- Order ID --}}
        <div class="mt-6 pt-6 border-t border-[#EFEBE9] text-center">
             <p class="text-xs text-[#BCAAA4]">Order ID: #{{ $order->id }}</p>
        </div>

    </div>

    {{-- Back Button --}}
    <div class="mt-8">
        <a href="{{ route('customer.menu') }}" class="inline-flex items-center gap-2 text-[#5D4037] font-bold hover:text-[#D84315] transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Menu
        </a>
    </div>

</div>
@endsection
