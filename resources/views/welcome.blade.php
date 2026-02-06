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
<body class="bg-[#F9F5F0] overflow-hidden">

    <!-- Main Container -->
    <div class="relative h-screen flex flex-col items-center justify-center p-6">
        
        <!-- Abstract Shapes -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-[#D7CCC8]/30 rounded-full blur-[80px] -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-[#FFCCBC]/20 rounded-full blur-[100px] translate-y-1/2 -translate-x-1/2"></div>
        
        <!-- Content Card -->
        <div class="relative z-10 w-full max-w-sm">
            
            <div class="text-center mb-10 animate__animated animate__fadeInDown">
                <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-gradient-to-br from-[#3E2723] to-[#5D4037] shadow-xl shadow-[#3E2723]/30 mb-6">
                    <span class="text-5xl">☕</span>
                </div>
                <h1 class="text-4xl font-bold text-[#3E2723] mb-2 font-display">Cafe App</h1>
                <p class="text-[#8D6E63] text-sm tracking-wide">YOUR DAILY DOSE OF HAPPINESS</p>
            </div>

            <!-- "Scan & Order" Card -->
            <div class="bg-white/80 backdrop-blur-md rounded-[2rem] p-6 shadow-[0_8px_40px_rgba(62,39,35,0.08)] border border-white/50 animate__animated animate__fadeInUp animate__delay-1s">
                
                @if(session('error'))
                    <div class="bg-red-50 text-red-500 p-3 rounded-xl mb-6 text-xs text-center border border-red-100">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="text-center mb-6">
                    <h2 class="text-xl font-bold text-[#3E2723] mb-1">Dine In</h2>
                    <p class="text-[#A1887F] text-xs">Scan the QR code on your table to view the menu.</p>
                </div>

                <a href="{{ url('/table/1') }}" class="group block w-full bg-[#3E2723] text-[#F9F5F0] py-4 rounded-xl text-center font-bold shadow-lg shadow-[#3E2723]/30 hover:shadow-xl hover:scale-[1.02] hover:bg-[#4E342E] transition-all duration-300 relative overflow-hidden">
                    <div class="absolute inset-0 bg-white/10 translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
                    <span class="relative flex items-center justify-center gap-2">
                        Start Ordering
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </span>
                </a>

                <div class="mt-8 pt-6 border-t border-[#D7CCC8]/30 text-center">
                    <a href="{{ route('admin.orders.index') }}" class="text-[10px] font-bold tracking-widest text-[#A1887F] hover:text-[#5D4037] transition-colors uppercase">
                        Staff Login
                    </a>
                </div>
            </div>

        </div>

    </div>

</body>
</html>
