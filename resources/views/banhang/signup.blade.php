@extends('banhang.layout.master')

@section('content')
<div class="bg-brand-surface min-h-screen py-16 flex items-center justify-center">
    <div class="container mx-auto px-4">
        <div class="max-w-xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden border border-brand-border/30">
            <!-- Header -->
            <div class="bg-brand-primary text-center py-8 px-6">
                <a href="{{ route('trangchu') }}" class="inline-block text-3xl font-bold text-brand-action tracking-tight mb-2">
                    <i class="fa-solid fa-bag-shopping mr-2"></i> MODERNSHOP
                </a>
                <p class="text-brand-surface/80 text-sm">Đăng ký thành viên để nhận nhiều ưu đãi hấp dẫn.</p>
            </div>

            <!-- Form -->
            <div class="p-8">
                @if(count($errors)>0)
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6 text-sm">
                        <ul class="list-disc pl-5">
                        @foreach($errors->all() as $err)
                            <li>{{$err}}</li>
                        @endforeach
                        </ul>
                    </div>
                @endif

                @if(Session::has('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6 text-sm">
                        {{ Session::get('success') }}
                    </div>
                @endif

                <form action="{{ route('signin.post') }}" method="post" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label for="fullname" class="block text-sm font-medium text-brand-text mb-2">Họ và tên <span class="text-red-500">*</span></label>
                        <input type="text" name="fullname" id="fullname" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-brand-action focus:ring-2 focus:ring-brand-action/20 outline-none transition-all">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-brand-text mb-2">Email address <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="email" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-brand-action focus:ring-2 focus:ring-brand-action/20 outline-none transition-all">
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="password" class="block text-sm font-medium text-brand-text mb-2">Mật khẩu <span class="text-red-500">*</span></label>
                            <input type="password" name="password" id="password" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-brand-action focus:ring-2 focus:ring-brand-action/20 outline-none transition-all">
                        </div>
                        
                        <div>
                            <label for="re_password" class="block text-sm font-medium text-brand-text mb-2">Nhập lại mật khẩu <span class="text-red-500">*</span></label>
                            <input type="password" name="re_password" id="re_password" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-brand-action focus:ring-2 focus:ring-brand-action/20 outline-none transition-all">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full bg-brand-action text-brand-primary font-bold uppercase tracking-widest py-4 rounded-lg hover:bg-brand-primary hover:text-white transition-colors duration-300 shadow-md">
                            Đăng ký
                        </button>
                    </div>
                </form>

                <div class="mt-8 text-center border-t border-gray-100 pt-6">
                    <p class="text-sm text-brand-text/70">
                        Đã có tài khoản? 
                        <a href="{{ route('login') }}" class="font-bold text-brand-action hover:text-brand-primary transition-colors">Đăng nhập</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
