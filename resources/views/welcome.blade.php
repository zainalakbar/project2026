<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Cafe App</title>
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .bg-pattern {
            background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.15) 1px, transparent 0);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-orange-400 to-red-500 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <!-- Decorative Circles -->
    <div class="absolute top-0 left-0 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2 animate__animated animate__pulse animate__infinite animate__slower"></div>
    <div class="absolute bottom-0 right-0 w-80 h-80 bg-yellow-300 opacity-20 rounded-full blur-3xl translate-x-1/3 translate-y-1/3 animate__animated animate__pulse animate__infinite animate__slower" style="animation-delay: 1s;"></div>

    <div class="bg-pattern absolute inset-0 opacity-30 pointer-events-none"></div>

    <div class="bg-white/95 backdrop-blur-xl p-8 rounded-3xl shadow-2xl text-center max-w-sm w-full relative z-10 animate__animated animate__zoomIn">
        
        <div class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm">
            <span class="text-4xl">☕</span>
        </div>

        <h1 class="text-3xl font-bold mb-2 text-gray-900 tracking-tight">Cafe App</h1>
        <p class="text-gray-500 mb-8 text-sm leading-relaxed">Experience a seamless ordering process. Scan your code to get started!</p>

        @if(session('error'))
            <div class="bg-red-50 text-red-600 p-3 rounded-xl mb-6 text-sm border border-red-100 flex items-center gap-2 justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                {{ session('error') }}
            </div>
        @endif

        <div class="space-y-3">
            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Select Your Table</p>
            
            <a href="{{ url('/table/1') }}" class="group block bg-white border border-gray-200 px-4 py-3 rounded-xl hover:border-orange-500 hover:shadow-lg hover:shadow-orange-500/20 transition-all duration-300 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-orange-50 text-orange-600 flex items-center justify-center text-xs font-bold group-hover:bg-orange-500 group-hover:text-white transition-colors">01</div>
                    <span class="font-medium text-gray-700 group-hover:text-orange-600">Scan Table 1</span>
                </div>
                <svg class="w-5 h-5 text-gray-300 group-hover:text-orange-500 transform group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>

            <a href="{{ url('/table/2') }}" class="group block bg-white border border-gray-200 px-4 py-3 rounded-xl hover:border-orange-500 hover:shadow-lg hover:shadow-orange-500/20 transition-all duration-300 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-orange-50 text-orange-600 flex items-center justify-center text-xs font-bold group-hover:bg-orange-500 group-hover:text-white transition-colors">02</div>
                    <span class="font-medium text-gray-700 group-hover:text-orange-600">Scan Table 2</span>
                </div>
                <svg class="w-5 h-5 text-gray-300 group-hover:text-orange-500 transform group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="mt-10 border-t border-gray-100 pt-6">
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-gray-400 hover:text-orange-500 transition-colors flex items-center justify-center gap-1">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Admin Dashboard
            </a>
        </div>
    </div>

</body>
</html>
