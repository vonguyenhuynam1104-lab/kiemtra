@extends('banhang.layout.master')

@section('content')
<div class="bg-slate-50 min-h-screen py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-extrabold text-slate-900 mb-8">Thông tin cá nhân</h1>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl mb-8 flex items-center shadow-sm">
                    <i class="fa-solid fa-circle-check text-emerald-500 mr-3 text-xl"></i>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-6 py-4 rounded-2xl mb-8 shadow-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Sidebar -->
                <div class="md:col-span-1">
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                        <div class="p-8 text-center border-b border-slate-100">
                            <div class="w-24 h-24 rounded-full bg-blue-50 border-4 border-white shadow-xl mx-auto flex items-center justify-center text-blue-600 mb-4 overflow-hidden">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->full_name) }}&background=eff6ff&color=2563eb&size=128" alt="{{ $user->full_name }}">
                            </div>
                            <h2 class="text-xl font-bold text-slate-900 line-clamp-1">{{ $user->full_name }}</h2>
                            <p class="text-sm text-slate-500">{{ $user->email }}</p>
                        </div>
                        <nav class="p-4 space-y-1">
                            <a href="{{ route('profile') }}" class="flex items-center gap-3 px-4 py-3 bg-blue-600 text-white font-bold rounded-2xl shadow-lg shadow-blue-200">
                                <i class="fa-solid fa-user"></i> Hồ sơ cá nhân
                            </a>
                            <a href="{{ route('my_orders') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-50 font-semibold rounded-2xl transition-all">
                                <i class="fa-solid fa-box"></i> Đơn hàng của tôi
                            </a>
                            <a href="{{ route('wishlist') }}" class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-50 font-semibold rounded-2xl transition-all">
                                <i class="fa-solid fa-heart"></i> Sản phẩm yêu thích
                            </a>
                            <form action="{{ route('logout') }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit" class="flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 font-semibold rounded-2xl transition-all w-full text-left">
                                    <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
                                </button>
                            </form>
                        </nav>
                    </div>
                </div>

                <!-- Main Form -->
                <div class="md:col-span-2">
                    <form action="{{ route('profile.update') }}" method="POST" class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                        @csrf
                        <div class="p-8 space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="col-span-2 md:col-span-1">
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Họ tên <span class="text-red-500">*</span></label>
                                    <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" required class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all">
                                </div>
                                <div class="col-span-2 md:col-span-1">
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Số điện thoại</label>
                                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all">
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-sm font-bold text-slate-700 mb-2">Địa chỉ</label>
                                    <input type="text" name="address" value="{{ old('address', $user->address) }}" class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all">
                                </div>
                            </div>

                            <div class="pt-6 border-t border-slate-100">
                                <h3 class="text-lg font-bold text-slate-900 mb-4">Thay đổi mật khẩu</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-2">Mật khẩu mới</label>
                                        <input type="password" name="password" placeholder="Để trống nếu không đổi" class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold text-slate-700 mb-2">Xác nhận mật khẩu mới</label>
                                        <input type="password" name="password_confirmation" placeholder="Để trống nếu không đổi" class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-600 outline-none transition-all">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="px-8 py-6 bg-slate-50 border-t border-slate-200 flex justify-end">
                            <button type="submit" class="px-10 py-4 bg-blue-600 hover:bg-blue-700 text-white font-extrabold rounded-2xl transition-all shadow-xl shadow-blue-200 active:scale-95">
                                Lưu thay đổi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
