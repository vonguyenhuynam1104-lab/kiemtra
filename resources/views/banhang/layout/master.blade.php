<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ModernShop</title>
    <base href="{{ asset('') }}">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            primary: '#1e293b',
                            action: '#2563eb',
                            surface: '#f8fafc',
                            text: '#0f172a',
                            border: '#e2e8f0'
                        }
                    },
                    fontFamily: {
                        sans: ['"Inter"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; color: #0f172a; }
        h1, h2, h3, h4, h5, h6 { font-weight: 700; }
        .text-action-gradient { background: linear-gradient(to right, #1e293b, #2563eb); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    
    @yield('styles')
</head>
<body class="min-h-screen flex flex-col">

    @include('banhang.layout.header')

    <main class="flex-grow pt-[80px]">
        @yield('content')
    </main>

    @include('banhang.layout.footer')

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    @yield('scripts')

    <!-- Premium Messenger Chat Bubble -->
    <div class="fixed bottom-6 right-6 z-[9999] flex flex-col items-end gap-4">
        <!-- Message Tooltip -->
        <div id="chat-tooltip" class="bg-white text-brand-primary px-4 py-2 rounded-xl shadow-xl border border-brand-border text-sm font-bold opacity-0 translate-y-2 transition-all duration-300 pointer-events-none mb-2">
            Liên hệ với chúng tôi! 👋
        </div>
        
        <!-- Messenger Button -->
        <a href="https://m.me/your_facebook_username" target="_blank" 
           class="group relative flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-700 text-white rounded-full shadow-2xl shadow-blue-500/40 hover:scale-110 active:scale-95 transition-all duration-300"
           onmouseenter="document.getElementById('chat-tooltip').classList.remove('opacity-0', 'translate-y-2'); document.getElementById('chat-tooltip').classList.add('opacity-100', 'translate-y-0')"
           onmouseleave="document.getElementById('chat-tooltip').classList.add('opacity-0', 'translate-y-2'); document.getElementById('chat-tooltip').classList.remove('opacity-100', 'translate-y-0')">
            
            <!-- Pulse Animation -->
            <span class="absolute inset-0 rounded-full bg-blue-500 animate-ping opacity-20 group-hover:hidden"></span>
            
            <!-- Icon -->
            <i class="fa-brands fa-facebook-messenger text-3xl"></i>
            
            <!-- Badge -->
            <span class="absolute top-0 right-0 w-4 h-4 bg-red-500 border-2 border-white rounded-full"></span>
        </a>
    </div>

    <style>
        @keyframes chat-pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .messenger-pulse {
            animation: chat-pulse 2s infinite ease-in-out;
        }
    </style>
</body>
</html>
