<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - ModernShop</title>
    <base href="{{ asset('') }}">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            primary: '#1e293b', // Slate 800
                            action: '#2563eb',  // Blue 600
                            surface: '#ffffff',
                            text: '#0f172a',
                            border: '#e2e8f0',
                        }
                    }
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer base {
            body { @apply bg-slate-50 text-slate-900 antialiased; }
        }
        @layer components {
            .nav-link { @apply flex items-center px-4 py-3 rounded-lg hover:bg-slate-800 transition-colors text-slate-300; }
            .nav-link.active { @apply bg-blue-600 text-white shadow-lg shadow-blue-900/20; }
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Sidebar -->
    <aside class="fixed inset-y-0 left-0 w-64 bg-slate-900 text-slate-300 transition-transform duration-300 transform md:translate-x-0 -translate-x-full z-30" id="sidebar">
        <div class="p-6 border-b border-slate-800">
            <h1 class="text-white text-2xl font-bold tracking-tight">ModernShop <span class="text-blue-500 text-sm block">Admin Panel</span></h1>
        </div>
        <nav class="mt-6 px-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge w-6"></i> <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.slide.list') }}" class="nav-link {{ Request::is('admin/slide*') ? 'active' : '' }}">
                <i class="fa-solid fa-images w-6"></i> <span>Slide Banner</span>
            </a>
            <a href="{{ route('admin.product.list') }}" class="nav-link {{ Request::is('admin/sanpham*') ? 'active' : '' }}">
                <i class="fa-solid fa-box w-6"></i> <span>Sản phẩm</span>
            </a>
            <a href="{{ route('admin.category.list') }}" class="nav-link {{ Request::is('admin/loaisanpham*') ? 'active' : '' }}">
                <i class="fa-solid fa-layer-group w-6"></i> <span>Loại sản phẩm</span>
            </a>
            <a href="{{ route('admin.user.list') }}" class="nav-link {{ Request::is('admin/user*') ? 'active' : '' }}">
                <i class="fa-solid fa-users w-6"></i> <span>Người dùng</span>
            </a>
            <a href="{{ route('admin.order.list') }}" class="nav-link {{ Request::is('admin/donhang*') ? 'active' : '' }}">
                <i class="fa-solid fa-receipt w-6"></i> <span>Đơn hàng</span>
            </a>
            <a href="{{ route('admin.contact.list') }}" class="nav-link {{ Request::is('admin/lienhe*') ? 'active' : '' }}">
                <i class="fa-solid fa-envelope w-6"></i> <span>Liên hệ</span>
            </a>
            <a href="{{ route('admin.coupon.list') }}" class="nav-link {{ Request::is('admin/coupon*') ? 'active' : '' }}">
                <i class="fa-solid fa-ticket w-6"></i> <span>Mã giảm giá</span>
            </a>
            <div class="h-px bg-slate-800 my-4 mx-2"></div>
            <a href="{{ route('admin.settings.index') }}" class="nav-link {{ Request::is('admin/settings*') ? 'active' : '' }}">
                <i class="fa-solid fa-gears w-6"></i> <span>Cấu hình</span>
            </a>
        </nav>
    </aside>

    <!-- Overlay -->
    <div class="fixed inset-0 bg-slate-900/50 z-20 md:hidden hidden" id="sidebar-overlay"></div>

    <!-- Main Content -->
    <div class="md:ml-64 flex flex-col min-h-screen">
        <!-- Top Nav -->
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-8 sticky top-0 z-10 shadow-sm">
            <button class="md:hidden p-2 -ml-2 text-slate-600 hover:text-slate-900" id="mobile-menu-button">
                <i class="fa-solid fa-bars-staggered text-xl"></i>
            </button>
            
            <div class="flex items-center space-x-6 ml-auto">
                <a href="{{ route('trangchu') }}" class="text-sm font-semibold text-slate-600 hover:text-blue-600 transition-colors flex items-center">
                    <i class="fa-solid fa-arrow-up-right-from-square mr-2"></i> Xem Website
                </a>
                <div class="h-6 w-px bg-slate-200"></div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center text-sm font-bold text-red-600 hover:text-red-700 transition-colors">
                        <i class="fa-solid fa-power-off mr-2"></i> Thoát
                    </button>
                </form>
            </div>
        </header>

        <main class="p-8 flex-1">
            @yield('content')
        </main>

        <footer class="p-8 border-t border-slate-200 text-center text-slate-500 text-sm">
            &copy; {{ date('Y') }} ModernShop Admin Panel. All rights reserved.
        </footer>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const mobileMenuButton = document.getElementById('mobile-menu-button');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        mobileMenuButton?.addEventListener('click', toggleSidebar);
        overlay?.addEventListener('click', toggleSidebar);
    </script>
</body>
</html>
