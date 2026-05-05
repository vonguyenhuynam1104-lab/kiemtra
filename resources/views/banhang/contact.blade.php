@extends('banhang.layout.master')

@section('content')
<!-- Map Header -->
<div class="w-full h-[400px] relative filter grayscale-[20%] sepia-[10%] opacity-90">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.517835073!2d106.6885!3d10.7726!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f3ae1a4f0b9%3A0x5b7bdb0e5c56db63!2zOTAtOTIgTMOqIFRo4buLIFJpw6puZywgUGjGsOG7nW5nIELhur9uIFRow6BuaCwgUXXhuq1uIDEsIFRow6BuaCBwaOG7kSBI4buTIENow60gTWluaCwgVmnhu4d0IE5hbQ!5e0!3m2!1svi!2s!4v1625000000000!" class="w-full h-full border-0" allowfullscreen="" loading="lazy"></iframe>
</div>

<div class="bg-brand-surface min-h-screen py-16 -mt-20 relative z-10">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="bg-white rounded-2xl shadow-xl border border-brand-border/30 overflow-hidden">
            <div class="flex flex-col lg:flex-row">
                
                <!-- Contact Form -->
                <div class="w-full lg:w-3/5 p-8 lg:p-12">
                    <div class="mb-8">
                        <span class="text-brand-action tracking-widest uppercase text-xs font-bold mb-2 block">Gửi Tin Nhắn</span>
                        <h2 class="text-3xl font-serif font-bold text-brand-primary mb-2">Liên Hệ Với Chúng Tôi</h2>
                        <div class="w-16 h-1 bg-brand-action mb-4"></div>
                        <p class="text-brand-text/70 text-sm leading-relaxed">Nếu bạn có bất kỳ câu hỏi nào về sản phẩm, dịch vụ hoặc cần hỗ trợ, vui lòng điền vào biểu mẫu bên dưới. Chúng tôi sẽ phản hồi trong thời gian sớm nhất.</p>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6 text-sm">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('lienhe.post') }}" method="post" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <input name="name" type="text" placeholder="Họ và tên (*)" value="{{ old('name') }}" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-brand-action focus:ring-2 focus:ring-brand-action/20 outline-none transition-all">
                                @error('name')<span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>@enderror
                            </div>
                            <div>
                                <input name="email" type="email" placeholder="Email (*)" value="{{ old('email') }}" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-brand-action focus:ring-2 focus:ring-brand-action/20 outline-none transition-all">
                                @error('email')<span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <input name="phone" type="text" placeholder="Số điện thoại" value="{{ old('phone') }}" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-brand-action focus:ring-2 focus:ring-brand-action/20 outline-none transition-all">
                            </div>
                            <div>
                                <input name="subject" type="text" placeholder="Tiêu đề" value="{{ old('subject') }}" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-brand-action focus:ring-2 focus:ring-brand-action/20 outline-none transition-all">
                            </div>
                        </div>
                        
                        <div>
                            <textarea name="message" placeholder="Nội dung tin nhắn (*)" rows="5" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-brand-action focus:ring-2 focus:ring-brand-action/20 outline-none transition-all resize-none">{{ old('message') }}</textarea>
                            @error('message')<span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>@enderror
                        </div>

                        <button type="submit" class="bg-brand-action text-brand-primary font-bold uppercase tracking-widest py-4 px-8 rounded-lg hover:bg-brand-primary hover:text-white transition-colors shadow-md">
                            Gửi tin nhắn <i class="fa fa-paper-plane ml-2"></i>
                        </button>
                    </form>
                </div>

                <!-- Contact Info Panel -->
                <div class="w-full lg:w-2/5 bg-brand-primary text-brand-surface p-8 lg:p-12 relative overflow-hidden">
                    <div class="absolute -top-24 -right-24 w-64 h-64 bg-brand-action/10 rounded-full blur-3xl"></div>
                    <div class="absolute bottom-0 left-0 w-full h-1/2 bg-gradient-to-t from-black/20 to-transparent"></div>
                    
                    <div class="relative z-10 h-full flex flex-col justify-center">
                        <div class="mb-10">
                            <h3 class="text-2xl font-serif font-bold text-brand-action mb-2 uppercase tracking-widest">Thông tin liên hệ</h3>
                            <div class="w-12 h-1 bg-brand-action"></div>
                        </div>

                        <ul class="space-y-8">
                            <li class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-full border border-brand-action/50 flex items-center justify-center text-brand-action flex-shrink-0">
                                    <i class="fa fa-map-marker-alt text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white mb-1 uppercase text-sm tracking-wider">Địa chỉ</h4>
                                    <p class="text-brand-surface/80 text-sm leading-relaxed">90-92 Lê Thị Riêng,<br>Phường Bến Thành, Quận 1<br>TP.HCM</p>
                                </div>
                            </li>

                            <li class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-full border border-brand-action/50 flex items-center justify-center text-brand-action flex-shrink-0">
                                    <i class="fa fa-phone text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white mb-1 uppercase text-sm tracking-wider">Điện thoại</h4>
                                    <p class="text-brand-surface/80 text-sm">Hotline: <a href="tel:01632967751" class="hover:text-brand-action transition-colors">0163 296 7751</a></p>
                                    <p class="text-brand-surface/80 text-sm">CSKH: <a href="tel:0123456789" class="hover:text-brand-action transition-colors">0123 456 789</a></p>
                                </div>
                            </li>

                            <li class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-full border border-brand-action/50 flex items-center justify-center text-brand-action flex-shrink-0">
                                    <i class="fa fa-envelope text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white mb-1 uppercase text-sm tracking-wider">Email</h4>
                                    <p class="text-brand-surface/80 text-sm"><a href="mailto:info@modernshop.com" class="hover:text-brand-action transition-colors">info@modernshop.com</a></p>
                                </div>
                            </li>
                            
                            <li class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-full border border-brand-action/50 flex items-center justify-center text-brand-action flex-shrink-0">
                                    <i class="fa fa-clock text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white mb-1 uppercase text-sm tracking-wider">Giờ làm việc</h4>
                                    <p class="text-brand-surface/80 text-sm">Thứ 2 - Thứ 6: 8:00 - 17:30</p>
                                    <p class="text-brand-surface/80 text-sm">Thứ 7: 8:00 - 12:00</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
