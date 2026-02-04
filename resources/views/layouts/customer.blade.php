<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Menu</title>
    
    <title>Cafe Menu</title>
    
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <!-- Vite Assets (Tailwind) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        .safe-area-bottom {
            padding-bottom: env(safe-area-inset-bottom);
        }
        /* Loader */
        #loader {
            position: fixed; inset: 0; z-index: 50;
            background: white; display: flex; justify-content: center; align-items: center;
            transition: opacity 0.5s ease;
        }
    </style>
</head>
<body class="bg-gray-50 pb-20 text-gray-800">

    <!-- Loader -->
    <div id="loader">
        <div class="animate__animated animate__pulse animate__infinite">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
        </div>
    </div>

    <!-- Header -->
    <header class="glass sticky top-0 z-20 transition-all duration-300">
        <div class="max-w-md mx-auto px-5 py-4 flex justify-between items-center">
            <h1 class="font-bold text-xl text-gray-900 tracking-tight flex items-center gap-2">
                <span class="text-orange-500">☕</span> Cafe App
            </h1>
            @if(session('table_number'))
                <span class="bg-orange-100 text-orange-600 text-xs font-semibold px-3 py-1 rounded-full shadow-sm animate__animated animate__fadeIn">
                    Table {{ session('table_number') }}
                </span>
            @endif
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-md mx-auto p-5 min-h-screen">
        @if(session('success'))
            <div class="animate__animated animate__fadeInDown bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded-xl mb-6 text-sm shadow-sm flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="animate__animated animate__shakeX bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Bottom Nav -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-100 shadow-[0_-5px_20px_rgba(0,0,0,0.05)] safe-area-bottom z-20">
        <div class="max-w-md mx-auto flex justify-around items-center h-16">
            <a href="{{ route('customer.menu') }}" class="flex flex-col items-center justify-center w-full h-full transition-colors {{ request()->routeIs('customer.menu') ? 'text-orange-600' : 'text-gray-400 hover:text-orange-400' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1 {{ request()->routeIs('customer.menu') ? 'fill-current' : 'fill-none stroke-current' }}" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span class="text-[10px] font-medium">Menu</span>
            </a>
            
            <a href="{{ route('customer.cart') }}" class="relative flex flex-col items-center justify-center w-full h-full transition-colors {{ request()->routeIs('customer.cart') ? 'text-orange-600' : 'text-gray-400 hover:text-orange-400' }}">
                <div class="relative">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1 {{ request()->routeIs('customer.cart') ? 'fill-current' : 'fill-none stroke-current' }}" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    @if(count(session('cart', [])) > 0)
                        <span class="absolute -top-2 -right-3 bg-red-500 text-white rounded-full min-w-[18px] h-[18px] flex items-center justify-center text-[10px] font-bold shadow-sm animate__animated animate__bounceIn">
                            {{ count(session('cart')) }}
                        </span>
                    @endif
                </div>
                <span class="text-[10px] font-medium">Cart</span>
            </a>
        </div>
    </nav>

    <script>
        // Remove loader logic with fallback
        function removeLoader() {
            const loader = document.getElementById('loader');
            if (loader) {
                loader.style.opacity = '0';
                setTimeout(() => loader.remove(), 500);
            }
        }

        window.addEventListener('load', removeLoader);
        
        // Fallback: force remove after 3 seconds if load event fails/stalls
        setTimeout(removeLoader, 3000);
    </script>
</body>
</html>
