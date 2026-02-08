@extends('layouts.customer')

@section('content')

<h2 class="text-2xl font-bold mb-6 text-[#3E2723]">Your Order</h2>

@if(count($cart) > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Cart Items List -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-[1.5rem] shadow-[0_2px_20px_rgba(62,39,35,0.05)] border border-[#F5EBE0] overflow-hidden animate__animated animate__fadeInUp">
                <div class="divide-y divide-[#D7CCC8]/30">
                    @php $total = 0; @endphp
                    @foreach($cart as $id => $item)
                        @php $total += $item['price'] * $item['quantity']; @endphp
                        <div class="p-5 flex gap-5 items-center hover:bg-[#F9F5F0]/50 transition-colors">
                            <div class="w-16 h-16 bg-[#F9F5F0] rounded-2xl overflow-hidden flex-shrink-0 border border-[#EFEBE9]">
                                 @if($item['image'])
                                    <img src="{{ asset('storage/' . $item['image']) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-[#BCAAA4]">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-[#3E2723] text-lg">{{ $item['name'] }}</h3>
                                <p class="text-xs text-[#8D6E63] font-bold">Rp {{ number_format($item['price']) }} / item</p>
                            </div>
                            
                            <!-- Quantity Controls -->
                            <div class="flex items-center gap-2 bg-[#F9F5F0] rounded-full p-1 border border-[#EFEBE9]">
                                <form action="{{ route('customer.cart.update') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="cart_id" value="{{ $id }}">
                                    <input type="hidden" name="action" value="decrease">
                                    <button class="w-7 h-7 flex items-center justify-center bg-white text-[#5D4037] rounded-full shadow-sm hover:bg-[#D7CCC8]/30 transition-colors">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                    </button>
                                </form>

                                <span class="text-sm font-bold text-[#3E2723] min-w-[20px] text-center">{{ $item['quantity'] }}</span>

                                <form action="{{ route('customer.cart.update') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="cart_id" value="{{ $id }}">
                                    <input type="hidden" name="action" value="increase">
                                    <button class="w-7 h-7 flex items-center justify-center bg-[#3E2723] text-white rounded-full shadow-md hover:bg-[#5D4037] transition-colors">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </button>
                                </form>
                            </div>
                            <div class="font-bold text-[#3E2723] text-lg">
                                Rp {{ number_format($item['price'] * $item['quantity']) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Checkout Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-[1.5rem] shadow-[0_8px_30px_rgba(62,39,35,0.08)] border border-[#F5EBE0] sticky top-24 animate__animated animate__fadeInUp bg-gradient-to-b from-white to-[#F9F5F0]" style="animation-delay: 0.1s;">
                
                <h3 class="font-bold mb-6 text-[#3E2723] flex items-center gap-2 text-lg">
                    <div class="w-8 h-8 bg-[#EFEBE9] rounded-full flex items-center justify-center text-[#5D4037]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    Customer Info
                </h3>

                <form action="{{ route('customer.checkout') }}" method="POST">
                    @csrf
                    
                    <!-- Order Type Selection -->
                    <div class="mb-6">
                        <label class="block text-[10px] font-bold tracking-widest text-[#A1887F] uppercase mb-3">Tipe Pesanan</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer relative">
                                <input type="radio" name="order_type" value="dine_in" class="peer sr-only" checked>
                                <div class="p-4 rounded-xl border border-[#D7CCC8]/50 bg-white hover:bg-[#F9F5F0] peer-checked:border-[#D84315] peer-checked:bg-[#FFF3E0] peer-checked:ring-1 peer-checked:ring-[#D84315] transition-all flex flex-col items-center gap-2 text-center group h-full">
                                    <span class="text-2xl group-hover:scale-110 transition-transform">🍽️</span>
                                    <span class="text-sm font-bold text-[#5D4037] peer-checked:text-[#D84315]">Makan di Sini</span>
                                </div>
                                <div class="absolute top-2 right-2 opacity-0 peer-checked:opacity-100 text-[#D84315] transition-opacity">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                </div>
                            </label>
                            
                            <label class="cursor-pointer relative">
                                <input type="radio" name="order_type" value="take_away" class="peer sr-only">
                                <div class="p-4 rounded-xl border border-[#D7CCC8]/50 bg-white hover:bg-[#F9F5F0] peer-checked:border-[#D84315] peer-checked:bg-[#FFF3E0] peer-checked:ring-1 peer-checked:ring-[#D84315] transition-all flex flex-col items-center gap-2 text-center group h-full">
                                    <span class="text-2xl group-hover:scale-110 transition-transform">🥡</span>
                                    <span class="text-sm font-bold text-[#5D4037] peer-checked:text-[#D84315]">Bawa Pulang</span>
                                </div>
                                <div class="absolute top-2 right-2 opacity-0 peer-checked:opacity-100 text-[#D84315] transition-opacity">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-[10px] font-bold tracking-widest text-[#A1887F] uppercase mb-2">Your Name</label>
                        <input type="text" name="customer_name" class="w-full border border-[#D7CCC8]/50 bg-white p-4 rounded-xl focus:border-[#D84315] focus:ring-2 focus:ring-[#FFCCBC]/50 outline-none transition-all text-[#3E2723] placeholder-[#BCAAA4]" placeholder="e.g. John Doe" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-[10px] font-bold tracking-widest text-[#A1887F] uppercase mb-3">Payment Method</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer relative">
                                <input type="radio" name="payment_method" value="tunai" class="peer sr-only" checked>
                                <div class="p-4 rounded-xl border border-[#D7CCC8]/50 bg-white hover:bg-[#F9F5F0] peer-checked:border-[#D84315] peer-checked:bg-[#FFF3E0] peer-checked:ring-1 peer-checked:ring-[#D84315] transition-all flex flex-col items-center gap-2 text-center group h-full">
                                    <span class="text-2xl group-hover:scale-110 transition-transform">💵</span>
                                    <span class="text-sm font-bold text-[#5D4037] peer-checked:text-[#D84315]">Bayar di Kasir</span>
                                </div>
                                <div class="absolute top-2 right-2 opacity-0 peer-checked:opacity-100 text-[#D84315] transition-opacity">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                </div>
                            </label>
                            
                            <label class="cursor-pointer relative">
                                <input type="radio" name="payment_method" value="qris" class="peer sr-only">
                                <div class="p-4 rounded-xl border border-[#D7CCC8]/50 bg-white hover:bg-[#F9F5F0] peer-checked:border-[#D84315] peer-checked:bg-[#FFF3E0] peer-checked:ring-1 peer-checked:ring-[#D84315] transition-all flex flex-col items-center gap-2 text-center group h-full">
                                    <span class="text-2xl group-hover:scale-110 transition-transform">📱</span>
                                    <span class="text-sm font-bold text-[#5D4037] peer-checked:text-[#D84315]">Scan QRCode</span>
                                </div>
                                <div class="absolute top-2 right-2 opacity-0 peer-checked:opacity-100 text-[#D84315] transition-opacity">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                </div>
                            </label>
                        </div>
                    </div>
                    
                    <div class="flex justify-between items-center mb-6 pt-6 border-t border-[#D7CCC8]/30">
                        <span class="text-[#5D4037] font-medium">Total Payment</span>
                        <span class="text-3xl font-extrabold text-[#D84315]">Rp {{ number_format($total) }}</span>
                    </div>

                    <button class="w-full bg-[#3E2723] text-[#F9F5F0] py-4 rounded-xl font-bold text-lg hover:bg-[#D84315] hover:shadow-lg hover:shadow-[#D84315]/30 transform hover:-translate-y-1 transition-all flex items-center justify-center gap-2">
                        <span>Confirm Order</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </form>

                <form action="{{ route('customer.cart.empty') }}" method="POST" class="mt-4 text-center">
                    @csrf
                    <button class="text-[#A1887F] text-xs font-bold hover:text-[#5D4037] transition-colors border-b border-transparent hover:border-[#5D4037]">Clear Cart</button>
                </form>
            </div>
        </div>

    </div>
@else
    <div class="text-center py-20 animate__animated animate__fadeIn">
        <div class="w-32 h-32 bg-[#EFEBE9] rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
            <svg class="w-12 h-12 text-[#A1887F]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <h3 class="text-xl font-bold text-[#3E2723] mb-2">Cart is Empty</h3>
        <p class="text-[#8D6E63] mb-8">Looks like you haven't ordered anything yet.</p>
        <a href="{{ route('customer.menu') }}" class="inline-block bg-[#3E2723] text-[#F9F5F0] px-8 py-3 rounded-full font-bold shadow-lg shadow-[#3E2723]/30 hover:bg-[#D84315] hover:shadow-[#D84315]/30 hover:-translate-y-1 transition-all">Browse Menu</a>
    </div>
@endif

@endsection
