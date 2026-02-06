<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Menu</title>
    
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!-- Vite Assets (Tailwind) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #F9F5F0; /* Soft Cream */
            color: #3E2723; /* Dark Coffee */
            -webkit-tap-highlight-color: transparent;
        }
        .glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(62, 39, 35, 0.05);
        }
        .safe-area-bottom {
            padding-bottom: env(safe-area-inset-bottom);
        }
        /* Loader */
        #loader {
            position: fixed; inset: 0; z-index: 50;
            background: #F9F5F0; display: flex; justify-content: center; align-items: center;
            transition: opacity 0.5s ease;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #E0C09E; border-radius: 10px; }
        
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="pb-24 antialiased selection:bg-[#D88D5B] selection:text-white">

    <!-- Loader -->
    <div id="loader">
        <div class="flex flex-col items-center gap-4">
            <div class="animate__animated animate__pulse animate__infinite">
                <!-- Coffee Cup Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-[#8D6E63]" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M5 3C3.89543 3 3 3.89543 3 5V13C3 15.2091 4.79086 17 7 17H13C15.2091 17 17 15.2091 17 13V5C17 3.89543 16.1046 3 15 3H5ZM19 5H20C21.1046 5 22 5.89543 22 7V10C22 11.1046 21.1046 12 20 12H19V5ZM15 19H7C6.44772 19 6 19.4477 6 20C6 20.5523 6.44772 21 7 21H15C15.5523 21 16 20.5523 16 20C16 19.4477 15.5523 19 15 19Z" />
                </svg>
            </div>
            <span class="text-sm font-medium tracking-widest text-[#5D4037] uppercase animate__animated animate__fadeIn">Brewing...</span>
        </div>
    </div>

    <!-- Header -->
    <header class="glass sticky top-0 z-50 transition-all duration-300">
        <div class="container mx-auto max-w-7xl px-6 py-4 flex justify-between items-center">
            <a href="{{ route('customer.menu') }}" class="flex items-center gap-2.5 group max-w-[70%]">
                <!-- Brand Icon -->
                <div class="w-9 h-9 md:w-10 md:h-10 rounded-xl bg-[#3E2723] flex flex-shrink-0 items-center justify-center text-[#F9F5F0] shadow-lg shadow-[#3E2723]/20 group-hover:scale-105 transition-transform duration-300">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                </div>
                
                <!-- Brand Text -->
                <div class="flex flex-col min-w-0">
                    <h1 class="font-serif font-black text-sm md:text-2xl text-[#3E2723] tracking-wider leading-none truncate">
                        DI HATI MOE
                    </h1>
                    <span class="text-[0.5rem] md:text-[0.65rem] text-[#8D6E63] tracking-[0.15em] md:tracking-[0.3em] font-medium uppercase mt-0.5 md:mt-1 border-t border-[#D7CCC8]/50 pt-0.5 truncate">
                        caffe and resto
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation Removed (Cart moved to Category Bar) -->

            @if(session('table_number'))
                <div class="hidden md:flex items-center gap-2 bg-[#EFEBE9] px-3 py-1.5 rounded-full border border-[#D7CCC8]">
                    <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                    <span class="text-[#5D4037] text-xs font-bold tracking-wide">
                        Table {{ session('table_number') }}
                    </span>
                </div>
            @endif
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto max-w-7xl p-5 min-h-screen">
        @if(session('success'))
            <div class="animate__animated animate__fadeInDown bg-[#E8F5E9] border border-[#C8E6C9] text-[#2E7D32] px-4 py-3 rounded-2xl mb-6 text-sm shadow-sm flex items-center gap-3">
                <div class="w-6 h-6 bg-[#C8E6C9] rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </div>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="animate__animated animate__shakeX bg-[#FFEBEE] border border-[#FFCDD2] text-[#C62828] px-4 py-3 rounded-2xl mb-6 text-sm shadow-sm flex items-center gap-3">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Bottom Nav -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white/95 backdrop-blur-md border-t border-[#D7CCC8]/30 shadow-[0_-5px_30px_rgba(62,39,35,0.08)] safe-area-bottom z-20 md:hidden rounded-t-[2rem]">
        <div class="max-w-md mx-auto flex justify-around items-center h-20 px-4">
            <a href="{{ route('customer.menu') }}" class="group flex items-center gap-3 px-5 py-2.5 rounded-full transition-all duration-300 {{ request()->routeIs('customer.menu') ? 'bg-[#3E2723] text-[#F9F5F0] shadow-lg shadow-[#3E2723]/20' : 'text-[#8D6E63] hover:bg-[#EFEBE9]' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('customer.menu') ? 'stroke-2' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <span class="text-xs font-semibold {{ request()->routeIs('customer.menu') ? 'block' : 'hidden md:block' }}">Menu</span>
            </a>
            
            <a href="{{ route('customer.cart') }}" class="group flex items-center gap-3 px-5 py-2.5 rounded-full transition-all duration-300 {{ request()->routeIs('customer.cart') ? 'bg-[#3E2723] text-[#F9F5F0] shadow-lg shadow-[#3E2723]/20' : 'text-[#8D6E63] hover:bg-[#EFEBE9]' }}">
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('customer.cart') ? 'stroke-2' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    @if(count(session('cart', [])) > 0)
                            <span class="cart-badge absolute -top-2 -right-2 bg-[#FF7043] text-white rounded-full w-5 h-5 flex items-center justify-center text-[10px] font-bold border-2 border-white animate__animated animate__zoomIn">
                                {{ count(session('cart')) }}
                            </span>
                        @endif
                        <span class="cart-badge absolute -top-2 -right-2 bg-[#FF7043] text-white rounded-full w-5 h-5 flex items-center justify-center text-[10px] font-bold border-2 border-white animate__animated animate__zoomIn hidden">0</span>
                </div>
                <span class="text-xs font-semibold {{ request()->routeIs('customer.cart') ? 'block' : 'hidden md:block' }}">Cart</span>
            </a>
        </div>
    </nav>

    <script>
        // Remove loader logic
        function removeLoader() {
            const loader = document.getElementById('loader');
            if (loader) {
                loader.style.opacity = '0';
                setTimeout(() => loader.remove(), 500);
            }
        }
        window.addEventListener('load', removeLoader);
        setTimeout(removeLoader, 3000); // Fallback
    </script>
</body>
</html>
