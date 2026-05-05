@extends('banhang.layout.master')

@section('content')
<div class="bg-brand-surface min-h-screen py-16 flex items-center justify-center">
    <div class="container mx-auto px-4">
        <div class="max-w-md mx-auto bg-white rounded-2xl shadow-xl overflow-hidden border border-brand-border/30">
            <!-- Header -->
            <div class="bg-brand-primary text-center py-8 px-6">
                <a href="{{ route('trangchu') }}" class="inline-block text-3xl font-bold text-brand-action tracking-tight mb-2">
                    <i class="fa-solid fa-bag-shopping mr-2"></i> MODERNSHOP
                </a>
                <p class="text-brand-surface/80 text-sm">Chào mừng bạn trở lại! Vui lòng đăng nhập.</p>
            </div>

            <!-- Form -->
            <div class="p-8">
                @if(Session::has('flag'))
                    <div class="bg-{{ Session::get('flag') == 'success' ? 'green' : 'red' }}-100 border border-{{ Session::get('flag') == 'success' ? 'green' : 'red' }}-400 text-{{ Session::get('flag') == 'success' ? 'green' : 'red' }}-700 px-4 py-3 rounded relative mb-6 text-sm" role="alert">
                        <span class="block sm:inline">{{ Session::get('message') }}</span>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="post" class="space-y-6">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-brand-text mb-2">Email address <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="email" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-brand-action focus:ring-2 focus:ring-brand-action/20 outline-none transition-all">
                    </div>
                    
                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="password" class="block text-sm font-medium text-brand-text">Password <span class="text-red-500">*</span></label>
                            <a href="#" class="text-xs text-brand-action hover:text-brand-primary transition-colors">Quên mật khẩu?</a>
                        </div>
                        <input type="password" name="password" id="password" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-brand-action focus:ring-2 focus:ring-brand-action/20 outline-none transition-all">
                    </div>

                    <button type="submit" class="w-full bg-brand-action text-brand-primary font-bold uppercase tracking-widest py-4 rounded-lg hover:bg-brand-primary hover:text-white transition-colors duration-300 shadow-md">
                        Đăng nhập
                    </button>
                </form>

                <div class="mt-8 text-center border-t border-gray-100 pt-6">
                    <p class="text-sm text-brand-text/70">
                        Chưa có tài khoản? 
                        <a href="{{ route('signin') }}" class="font-bold text-brand-action hover:text-brand-primary transition-colors">Đăng ký ngay</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
