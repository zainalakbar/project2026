@extends('layouts.customer')

@section('content')

<!-- Search & Filter Tab -->
<div class="mb-8 sticky top-[4.15rem] md:top-[4.5rem] z-40 transition-all duration-300">
    <div class="flex items-center justify-between gap-4 bg-[#F9F5F0] -mx-5 px-5 md:mx-0 md:px-0 md:bg-transparent border-b border-[#D7CCC8]/20 md:border-none pt-2 pb-4 md:py-0">
        
        <!-- Category Scroll (Left Side) -->
        <div class="relative group flex-1 min-w-0 md:bg-[#F9F5F0] md:rounded-full md:px-2 md:shadow-sm md:border md:border-[#D7CCC8]/30">
            <!-- Scrollable Container -->
            <div class="flex items-center gap-3 overflow-x-auto no-scrollbar pr-20 md:pr-4 snap-x whitespace-nowrap md:py-2">
                @foreach($categories as $index => $category)
                    @if($category->menus->count() > 0)
                        <a href="#cat-{{ $category->id }}" 
                           data-special="{{ $category->name === 'Special Food' ? 'true' : 'false' }}"
                           class="category-link flex-shrink-0 px-6 py-2.5 rounded-full text-sm font-bold transition-all duration-300 snap-center {{ $category->name === 'Special Food' ? 'bg-gradient-to-r from-amber-400 to-orange-500 text-white shadow-md shadow-orange-500/30 border-none' : ($index == 0 ? 'active bg-[#3E2723] text-[#F9F5F0] shadow-md shadow-[#3E2723]/20' : 'bg-white text-[#A1887F] border border-[#D7CCC8]/50 hover:bg-[#EFEBE9] hover:text-[#5D4037]') }}"
                           onclick="setActiveCategory(this)">
                            {{ $category->name }}
                        </a>
                    @endif
                @endforeach
            </div>
            
            <!-- Right Fade Gradient (Visual Cue) -->
            <div class="absolute top-0 right-0 bottom-0 w-24 bg-gradient-to-l from-[#F9F5F0] via-[#F9F5F0]/80 to-transparent pointer-events-none z-10 md:rounded-r-full"></div>
        </div>

        <!-- Desktop Cart (Right Side - Hidden on Mobile) -->
        <a href="{{ route('customer.cart') }}" class="hidden md:flex items-center gap-3 bg-[#3E2723] text-[#F9F5F0] px-6 py-3 rounded-full font-bold shadow-lg shadow-[#3E2723]/20 hover:bg-[#4E342E] hover:scale-105 transition-all flex-shrink-0">
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                @if(count(session('cart', [])) > 0)
                    <span class="cart-badge absolute -top-2 -right-2 bg-[#D84315] text-white rounded-full w-5 h-5 flex items-center justify-center text-[10px] font-bold border-2 border-[#3E2723] animate__animated">
                        {{ count(session('cart')) }}
                    </span>
                @else
                     <span class="cart-badge absolute -top-2 -right-2 bg-[#D84315] text-white rounded-full w-5 h-5 flex items-center justify-center text-[10px] font-bold border-2 border-[#3E2723] animate__animated hidden">
                        0
                    </span>
                @endif
            </div>
            <span>Your Cart</span>
        </a>

    </div>
</div>

<script>
    function setActiveCategory(element) {
        document.querySelectorAll('.category-link').forEach(link => {
            // Reset to Inactive State
            const isSpecial = link.getAttribute('data-special') === 'true';
            if (isSpecial) {
                link.className = "category-link flex-shrink-0 px-6 py-2.5 rounded-full text-sm font-bold transition-all duration-300 snap-center bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100/80";
            } else {
                link.className = "category-link flex-shrink-0 px-6 py-2.5 rounded-full text-sm font-bold transition-all duration-300 snap-center bg-white text-[#A1887F] border border-[#D7CCC8]/50 hover:bg-[#EFEBE9] hover:text-[#5D4037]";
            }
        });

        // Set Clicked Element to Active State
        const isTargetSpecial = element.getAttribute('data-special') === 'true';
        if (isTargetSpecial) {
            element.className = "category-link flex-shrink-0 px-6 py-2.5 rounded-full text-sm font-bold transition-all duration-300 snap-center active bg-gradient-to-r from-amber-400 to-orange-500 text-white shadow-md shadow-orange-500/30 border-none transform scale-105";
        } else {
            element.className = "category-link flex-shrink-0 px-6 py-2.5 rounded-full text-sm font-bold transition-all duration-300 snap-center active bg-[#3E2723] text-[#F9F5F0] shadow-md shadow-[#3E2723]/20";
        }
    }

    async function addToCart(event) {
        event.preventDefault();
        const form = event.target;
        const formData = new FormData(form);
        const button = form.querySelector('button');
        const originalContent = button.innerHTML;

        // Visual Feedback (Loading)
        button.disabled = true;
        button.innerHTML = `<svg class="animate-spin h-4 w-4 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>`;

        try {
            const response = await fetch("{{ route('customer.cart.add') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                // Update Badge Counts
                document.querySelectorAll('.cart-badge').forEach(badge => {
                    badge.innerText = data.cartCount;
                    badge.classList.remove('hidden');
                    badge.classList.add('animate__rubberBand'); // Add animation
                    setTimeout(() => badge.classList.remove('animate__rubberBand'), 1000);
                });

                // Show Success Animation on Button
                button.innerHTML = "✅";
                button.classList.add('bg-green-500', 'border-green-500', 'text-white');
                if(button.classList.contains('bg-[#3E2723]')) button.classList.remove('bg-[#3E2723]');
                
                setTimeout(() => {
                    button.innerHTML = originalContent;
                    button.disabled = false;
                    button.classList.remove('bg-green-500', 'border-green-500', 'text-white');
                    if(!button.classList.contains('bg-white')) button.classList.add('bg-[#3E2723]');
                }, 1500);
            }
        } catch (error) {
            console.error('Error:', error);
            button.innerHTML = "❌";
            setTimeout(() => {
                button.innerHTML = originalContent;
                button.disabled = false;
            }, 1000);
        }
    }
</script>

<div class="space-y-10 pb-24">
    @foreach($categories as $category)
        @if($category->menus->count() > 0)
            <div id="cat-{{ $category->id }}" class="scroll-mt-48">
                <!-- Section Title -->
                <div class="flex items-center gap-3 mb-5">
                    @if($category->name === 'Special Food')
                        <div class="h-8 w-1.5 bg-gradient-to-b from-amber-400 to-orange-500 rounded-full shadow-lg shadow-orange-500/40"></div>
                        <h2 class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-orange-600 flex items-center gap-2">
                            <span>✨</span> {{ $category->name }} <span>✨</span>
                        </h2>
                        <div class="h-px bg-gradient-to-r from-amber-300/50 to-transparent flex-1 ml-2"></div>
                    @else
                        <div class="h-8 w-1.5 bg-[#D88D5B] rounded-full"></div>
                        <h2 class="text-xl font-bold text-[#3E2723]">{{ $category->name }}</h2>
                        <div class="h-px bg-[#D7CCC8]/50 flex-1 ml-2"></div>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach($category->menus as $menu)
                        <div class="group bg-white rounded-[1.5rem] p-4 shadow-[0_2px_20px_rgba(62,39,35,0.05)] border border-[#F5EBE0] flex items-center gap-4 hover:shadow-[0_8px_30px_rgba(62,39,35,0.1)] transition-all duration-300 relative overflow-hidden">
                            
                            <!-- Background Accent -->
                            <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-[#FBE9E7] rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-2xl"></div>

                            <!-- Image -->
                            <div class="w-24 h-24 flex-shrink-0 bg-[#F9F5F0] rounded-2xl overflow-hidden relative shadow-inner">
                                @if($menu->image)
                                    <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-[#BCAAA4] bg-[#EFEBE9]/50">
                                        <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Content -->
                            <div class="flex-1 relative z-10">
                                <h3 class="font-bold text-[#3E2723] text-lg leading-tight group-hover:text-[#D88D5B] transition-colors mb-1">{{ $menu->name }}</h3>
                                <p class="text-[10px] text-[#8D6E63] line-clamp-2 mb-3 leading-relaxed font-medium">{{ $menu->description }}</p>
                                
                                @if($menu->price_hot || $menu->price_ice)
                                    <!-- Variant Options -->
                                    <div class="flex flex-wrap gap-2 mt-2">
                                        @if($menu->price_hot)
                                        <form onsubmit="addToCart(event)" action="{{ route('customer.cart.add') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                            <input type="hidden" name="variant" value="hot">
                                            <button class="bg-[#FFCCBC]/20 text-[#D84315] border border-[#FFAB91] px-3 py-1 rounded-full text-[10px] font-bold hover:bg-[#D84315] hover:text-white hover:border-[#D84315] transition-all flex items-center gap-1 shadow-sm">
                                                🔥 Hot {{ number_format($menu->price_hot/1000) }}K
                                            </button>
                                        </form>
                                        @endif

                                        @if($menu->price_ice)
                                        <form onsubmit="addToCart(event)" action="{{ route('customer.cart.add') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                            <input type="hidden" name="variant" value="ice">
                                            <button class="bg-[#E1F5FE] text-[#0288D1] border border-[#81D4FA] px-3 py-1 rounded-full text-[10px] font-bold hover:bg-[#0288D1] hover:text-white hover:border-[#0288D1] transition-all flex items-center gap-1 shadow-sm">
                                                ❄️ Ice {{ number_format($menu->price_ice/1000) }}K
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                @else
                                    <!-- Regular Item -->
                                    <div class="flex justify-between items-center mt-1">
                                        <span class="font-extrabold text-[#3E2723] text-lg">Rp {{ number_format($menu->price/1000) }}K</span>
                                        <form onsubmit="addToCart(event)" action="{{ route('customer.cart.add') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                                            <button class="bg-[#3E2723] text-[#F9F5F0] w-9 h-9 rounded-full flex items-center justify-center shadow-lg shadow-[#3E2723]/30 hover:bg-[#D88D5B] hover:shadow-[#D88D5B]/40 hover:scale-110 active:scale-95 transition-all">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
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
@endsection
