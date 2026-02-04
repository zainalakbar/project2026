@extends('layouts.customer')

@extends('layouts.customer')

@section('content')

<h2 class="text-2xl font-bold mb-6 text-gray-900">Your Order</h2>

@if(count($cart) > 0)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6 animate__animated animate__fadeInUp">
        <div class="divide-y divide-gray-100">
            @php $total = 0; @endphp
            @foreach($cart as $id => $item)
                @php $total += $item['price'] * $item['quantity']; @endphp
                <div class="p-4 flex gap-4 items-center">
                    <div class="w-14 h-14 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                         @if($item['image'])
                            <img src="{{ asset('storage/' . $item['image']) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-800">{{ $item['name'] }}</h3>
                        <p class="text-xs text-gray-500">Rp {{ number_format($item['price']) }} x {{ $item['quantity'] }}</p>
                    </div>
                    <div class="font-bold text-gray-900">
                        Rp {{ number_format($item['price'] * $item['quantity']) }}
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="p-5 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
            <span class="text-gray-500 font-medium">Total Payment</span>
            <span class="text-2xl font-bold text-orange-600">Rp {{ number_format($total) }}</span>
        </div>
    </div>

    <!-- Checkout Form -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-20 animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
        <h3 class="font-bold mb-4 text-gray-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            Customer Info
        </h3>
        <form action="{{ route('customer.checkout') }}" method="POST">
            @csrf
            <div class="mb-6">
                <input type="text" name="customer_name" class="w-full border border-gray-200 bg-gray-50 p-3 rounded-xl focus:border-orange-500 focus:ring-2 focus:ring-orange-200 outline-none transition-all" placeholder="Enter your name (e.g., John)" required>
            </div>
            
            <button class="w-full bg-gradient-to-r from-orange-500 to-red-500 text-white py-4 rounded-xl font-bold text-lg hover:shadow-lg hover:shadow-orange-500/30 transform hover:-translate-y-1 transition-all">
                Confirm Order 🚀
            </button>
        </form>

        <form action="{{ route('customer.cart.empty') }}" method="POST" class="mt-4 text-center">
            @csrf
            <button class="text-red-400 text-sm hover:text-red-600 transition-colors">Clear Cart</button>
        </form>
    </div>
@else
    <div class="text-center py-20 animate__animated animate__fadeIn">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <h3 class="text-lg font-bold text-gray-900 mb-2">Cart is Empty</h3>
        <p class="text-gray-500 mb-8">Looks like you haven't ordered anything yet.</p>
        <a href="{{ route('customer.menu') }}" class="inline-block bg-orange-500 text-white px-8 py-3 rounded-full font-bold shadow-lg shadow-orange-500/30 hover:bg-orange-600 transition-all">Browse Menu</a>
    </div>
@endif

@endsection
