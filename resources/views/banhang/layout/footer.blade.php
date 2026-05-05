<footer class="bg-brand-primary text-brand-surface pt-16 pb-8 mt-12 border-t-4 border-brand-action">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            <!-- Brand -->
            <div class="space-y-6">
                <a href="{{ route('trangchu') }}" class="text-3xl font-serif font-bold text-brand-action tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-bag-shopping"></i> MODERNSHOP
                </a>
                <p class="text-sm leading-relaxed text-brand-surface/80">
                    Chúng tôi mang đến những sản phẩm chất lượng cao nhất, được tuyển chọn kỹ lưỡng để mang lại trải nghiệm mua sắm tuyệt vời nhất cho khách hàng.
                </p>
                <div class="flex gap-4">
                    <a href="#" class="w-10 h-10 rounded-full border border-brand-action text-brand-action flex items-center justify-center hover:bg-brand-action hover:text-brand-primary transition-colors"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full border border-brand-action text-brand-action flex items-center justify-center hover:bg-brand-action hover:text-brand-primary transition-colors"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full border border-brand-action text-brand-action flex items-center justify-center hover:bg-brand-action hover:text-brand-primary transition-colors"><i class="fab fa-twitter"></i></a>
                </div>
            </div>

            <!-- Links -->
            <div>
                <h4 class="text-lg font-serif font-bold text-brand-action mb-6 uppercase tracking-widest">Khám phá</h4>
                <ul class="space-y-4 text-sm text-brand-surface/80">
                    <li><a href="{{ route('trangchu') }}" class="hover:text-brand-action transition-colors flex items-center gap-2"><i class="fa fa-chevron-right text-[10px]"></i> Trang chủ</a></li>
                    <li><a href="{{ route('gioithieu') }}" class="hover:text-brand-action transition-colors flex items-center gap-2"><i class="fa fa-chevron-right text-[10px]"></i> Về chúng tôi</a></li>
                    <li><a href="#new-products" class="hover:text-brand-action transition-colors flex items-center gap-2"><i class="fa fa-chevron-right text-[10px]"></i> Sản phẩm</a></li>
                    <li><a href="{{ route('lienhe') }}" class="hover:text-brand-action transition-colors flex items-center gap-2"><i class="fa fa-chevron-right text-[10px]"></i> Liên hệ</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="text-lg font-serif font-bold text-brand-action mb-6 uppercase tracking-widest">Liên hệ</h4>
                <ul class="space-y-4 text-sm text-brand-surface/80">
                    <li class="flex items-start gap-3">
                        <i class="fa fa-map-marker-alt mt-1 text-brand-action"></i>
                        <span>90-92 Lê Thị Riêng<br>Bến Thành, Quận 1, TP.HCM</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa fa-phone text-brand-action"></i>
                        <span>0163 296 7751</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa fa-envelope text-brand-action"></i>
                        <span>contact@modernshop.com</span>
                    </li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div>
                <h4 class="text-lg font-serif font-bold text-brand-action mb-6 uppercase tracking-widest">Đăng ký nhận tin</h4>
                <p class="text-sm text-brand-surface/80 mb-4">Nhận thông tin ưu đãi mới nhất từ ModernShop.</p>
                <form action="#" method="post" class="relative">
                    @csrf
                    <input type="email" name="your_email" placeholder="Email của bạn..." class="w-full bg-transparent border-b border-brand-action py-2 text-sm text-white placeholder:text-brand-surface/50 outline-none focus:border-white transition-colors pr-10">
                    <button type="submit" class="absolute right-0 top-1 text-brand-action hover:text-white transition-colors">
                        <i class="fa fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Copyright -->
        <div class="pt-8 border-t border-brand-surface/20 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-brand-surface/60">
            <p>&copy; {{ date('Y') }} ModernShop. All rights reserved.</p>
            <div class="flex items-center gap-4 text-xl">
                <i class="fab fa-cc-visa"></i>
                <i class="fab fa-cc-mastercard"></i>
                <i class="fab fa-cc-paypal"></i>
            </div>
        </div>
    </div>
</footer>
