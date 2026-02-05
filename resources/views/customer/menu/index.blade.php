@extends('layouts.customer')

@section('content')

<!-- Search & Filter (Visual only for now) -->
<div class="mb-6 sticky top-20 z-10">
    <div class="bg-white p-2 rounded-xl shadow-lg border border-gray-100 flex gap-2 overflow-x-auto no-scrollbar">
        @foreach($categories as $index => $category)
        <a href="#cat-{{ $category->id }}" class="flex-shrink-0 px-4 py-2 rounded-lg text-sm font-medium transition-all {{ $index == 0 ? 'bg-orange-500 text-white shadow-orange-500/30 shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            {{ $category->name }}
        </a>
        @endforeach
    </div>
</div>

<div class="space-y-8 pb-20">
    @foreach($categories as $category)
        @if($category->menus->count() > 0)
            <div id="cat-{{ $category->id }}" class="scroll-mt-32">
                <h2 class="text-lg font-bold mb-4 text-gray-800 flex items-center gap-2">
                    <span class="w-1 h-6 bg-orange-500 rounded-full"></span>
                    {{ $category->name }}
                </h2>
                <div class="grid grid-cols-1 gap-4">
                    @foreach($category->menus as $menu)
                        <div class="group bg-white p-3 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                            <!-- Image -->
                            <div class="w-24 h-24 flex-shrink-0 bg-gray-100 rounded-xl overflow-hidden relative">
                                @if($menu->image)
                                    <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-gray-300 bg-gray-50">
                                        <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <span class="text-[10px]">No Img</span>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Content -->
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-900 group-hover:text-orange-600 transition-colors">{{ $menu->name }}</h3>
                                <p class="text-xs text-gray-500 line-clamp-2 mb-2 leading-relaxed">{{ $menu->description }}</p>
                                
                                @if($menu->price_hot || $menu->price_ice)
                                    <!-- Variant Options -->
                                    <div class="flex flex-wrap gap-2 mt-2">
                                        @if($menu->price_hot)
                                        <form action="{{ route('customer.cart.add') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                            <input type="hidden" name="variant" value="hot">
                                            <button class="bg-red-50 text-red-600 border border-red-200 px-3 py-1 rounded-full text-[10px] font-bold hover:bg-red-500 hover:text-white transition-colors flex items-center gap-1">
                                                🔥 Hot {{ number_format($menu->price_hot/1000) }}K
                                            </button>
                                        </form>
                                        @endif

                                        @if($menu->price_ice)
                                        <form action="{{ route('customer.cart.add') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                            <input type="hidden" name="variant" value="ice">
                                            <button class="bg-blue-50 text-blue-600 border border-blue-200 px-3 py-1 rounded-full text-[10px] font-bold hover:bg-blue-500 hover:text-white transition-colors flex items-center gap-1">
                                                ❄️ Ice {{ number_format($menu->price_ice/1000) }}K
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                @else
                                    <!-- Regular Item -->
                                    <div class="flex justify-between items-center mt-2">
                                        <span class="font-bold text-lg text-gray-800">Rp {{ number_format($menu->price) }}</span>
                                        <form action="{{ route('customer.cart.add') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                            <button class="bg-orange-500 text-white w-8 h-8 rounded-full flex items-center justify-center shadow-lg shadow-orange-500/40 hover:bg-orange-600 hover:scale-110 active:scale-90 transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                                
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
</div>

<style>
    html { scroll-behavior: smooth; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

@endsection
