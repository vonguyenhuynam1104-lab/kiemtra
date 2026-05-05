<header class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-md shadow-sm border-b border-brand-border/30">
    <!-- Top Bar -->
    <div class="bg-brand-primary text-brand-surface py-2 text-xs">
        <div class="container mx-auto px-4 lg:px-8 flex justify-between items-center">
            <div class="flex items-center gap-6">
                <span class="flex items-center gap-2"><i class="fa fa-map-marker-alt text-brand-action"></i> 90-92 Lê Thị Riêng, Quận 1</span>
                <span class="hidden md:flex items-center gap-2"><i class="fa fa-phone text-brand-action"></i> 0163 296 7751</span>
            </div>
            <div class="flex items-center gap-4">
                @if(Auth::check())
                    <div class="relative group/user">
                        <button class="flex items-center gap-2 hover:text-brand-action transition-colors">
                            <i class="fa fa-user text-brand-action"></i> {{Auth::user()->full_name}}
                            <i class="fa-solid fa-chevron-down text-[10px]"></i>
                        </button>
                        <div class="absolute top-full right-0 w-48 bg-white border border-brand-border shadow-xl opacity-0 invisible group-hover/user:opacity-100 group-hover/user:visible transition-all duration-200 rounded-lg mt-2 overflow-hidden z-50">
                            <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-brand-text hover:bg-brand-surface hover:text-brand-action transition-colors">
                                <i class="fa-solid fa-user-circle mr-2"></i> Thông tin cá nhân
                            </a>
                            <a href="{{ route('my_orders') }}" class="block px-4 py-2 text-sm text-brand-text hover:bg-brand-surface hover:text-brand-action transition-colors">
                                <i class="fa-solid fa-clock-rotate-left mr-2"></i> Đơn hàng của tôi
                            </a>
                            @if(Auth::user()->level == 1)
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-brand-text hover:bg-brand-surface hover:text-brand-action transition-colors">
                                    <i class="fa-solid fa-user-shield mr-2"></i> Quản trị hệ thống
                                </a>
                            @endif
                            <div class="border-t border-brand-border"></div>
                            <a href="{{route('logout')}}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                <i class="fa-solid fa-power-off mr-2"></i> Đăng xuất
                            </a>
                        </div>
                    </div>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @else
                    <a href="{{route('signin')}}" class="hover:text-brand-action transition-colors">Đăng ký</a>
                    <span class="text-brand-action/30">|</span>
                    <a href="{{route('login')}}" class="hover:text-brand-action transition-colors">Đăng nhập</a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <div class="container mx-auto px-4 lg:px-8 py-4 flex items-center justify-between">
        <!-- Logo -->
        <a href="{{ route('trangchu') }}" class="text-2xl md:text-3xl font-bold text-brand-primary tracking-wider flex items-center gap-2">
            <i class="fa-solid fa-bag-shopping text-brand-action"></i>
            MODERNSHOP
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden lg:flex items-center gap-8">
            <div class="relative group">
                <button class="flex items-center gap-2 text-sm font-semibold uppercase tracking-wider text-brand-text hover:text-brand-action transition-colors">
                    <i class="fa-solid fa-bars-staggered"></i> Danh mục
                </button>
                <!-- Mega Menu Dropdown -->
                <div class="absolute top-full -left-4 w-[600px] bg-white border border-brand-border shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 p-6 grid grid-cols-3 gap-6 rounded-lg mt-4">
                    @if(isset($loai_sp))
                        @foreach($loai_sp as $loai)
                        <a href="{{ route('loaisanpham', $loai->id) }}" class="flex flex-col gap-1 p-3 hover:bg-brand-surface rounded-md transition-colors">
                            <span class="font-bold text-brand-text">{{ $loai->name }}</span>
                            <span class="text-xs text-slate-500 line-clamp-1">{{ $loai->description }}</span>
                        </a>
                        @endforeach
                    @endif
                </div>
            </div>
            <a href="{{ route('trangchu') }}" class="text-brand-text hover:text-brand-action font-semibold uppercase text-sm tracking-wider transition-colors">Trang chủ</a>
            <a href="{{ route('gioithieu') }}" class="text-brand-text hover:text-brand-action font-semibold uppercase text-sm tracking-wider transition-colors">Giới thiệu</a>
            <a href="{{ route('lienhe') }}" class="text-brand-text hover:text-brand-action font-semibold uppercase text-sm tracking-wider transition-colors">Liên hệ</a>
        </nav>

        <!-- Search & Cart -->
        <div class="flex items-center gap-6">
            <form action="{{route('search')}}" method="GET" class="hidden md:flex items-center bg-brand-surface border border-brand-border rounded-full px-4 py-1.5 focus-within:border-brand-action transition-all group/search">
                <input type="text" name="key" placeholder="Tìm kiếm sản phẩm..." class="bg-transparent border-none outline-none text-sm w-40 focus:w-56 transition-all placeholder:text-brand-text/40">
                <button type="submit" class="text-brand-text group-hover/search:text-brand-action transition-colors"><i class="fa fa-search"></i></button>
            </form>

            @php
                $cartItems = session('cart', []);
                $cartTotalQty = 0;
                foreach($cartItems as $ci) {
                    $cartTotalQty += $ci['qty'];
                }
                $wishlistCount = session('wishlist') ? count(session('wishlist')) : 0;
            @endphp
            
            <a href="{{ route('wishlist') }}" class="text-brand-text hover:text-brand-action transition-colors flex items-center gap-2">
                <div class="relative">
                    <i class="fa-solid fa-heart text-xl"></i>
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-bold">{{ $wishlistCount }}</span>
                </div>
            </a>

            <div class="relative group cursor-pointer">
                <a href="{{ route('giohang') }}" class="text-brand-text hover:text-brand-action transition-colors flex items-center gap-2">
                    <div class="relative">
                        <i class="fa-solid fa-bag-shopping text-xl"></i>
                        <span class="absolute -top-2 -right-2 bg-brand-action text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-bold">{{ $cartTotalQty }}</span>
                    </div>
                </a>
            </div>
            
            <!-- Mobile Menu Toggle -->
            <button class="lg:hidden text-2xl text-brand-text hover:text-brand-action transition-colors">
                <i class="fa fa-bars"></i>
            </button>
        </div>
    </div>
</header>
