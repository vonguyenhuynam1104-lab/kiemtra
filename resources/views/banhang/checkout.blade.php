@extends('banhang.layout.master')

@section('content')
<div class="bg-brand-surface min-h-screen py-12 lg:py-20">
    <div class="container mx-auto px-4 lg:px-8">
        
        <div class="flex flex-col items-center text-center mb-12">
            <span class="text-brand-action tracking-widest uppercase text-xs font-bold mb-2">Checkout</span>
            <h2 class="text-3xl lg:text-4xl font-serif font-bold text-brand-primary">Đặt Hàng</h2>
            <div class="w-16 h-1 bg-brand-action mt-4 mb-2"></div>
        </div>

        @if(session('success'))
            <div class="max-w-4xl mx-auto bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-8 text-sm">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="max-w-4xl mx-auto bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-8 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @php
            $cart = session('cart', []);
            $totalQty = 0;
            $totalPrice = 0;
            foreach($cart as $ci){
                $totalQty += $ci['qty'];
                $totalPrice += $ci['price'];
            }
        @endphp

        @if(empty($cart))
            <div class="max-w-md mx-auto text-center py-16 bg-white rounded-2xl shadow-sm border border-brand-border/30">
                <i class="fa fa-shopping-basket text-6xl text-brand-action mb-6"></i>
                <h3 class="text-xl font-serif font-bold text-brand-text mb-4">Giỏ hàng trống</h3>
                <p class="text-brand-text/60 mb-8">Vui lòng thêm sản phẩm trước khi đặt hàng.</p>
                <a href="{{route('trangchu')}}" class="inline-block px-8 py-3 bg-brand-action text-white font-bold uppercase tracking-widest rounded hover:bg-brand-primary transition-colors text-sm">
                    Quay về trang chủ
                </a>
            </div>
        @else
            <form action="{{ route('dathang.post') }}" method="post">
                @csrf
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- Billing Details -->
                    <div class="w-full lg:w-7/12 xl:w-2/3">
                        <div class="bg-white rounded-2xl shadow-sm border border-brand-border/30 p-6 md:p-8">
                            <h3 class="text-xl font-serif font-bold text-brand-primary border-b border-brand-border/30 pb-4 mb-6 uppercase tracking-widest">Thông tin giao hàng</h3>
                            
                            <div class="space-y-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-brand-text mb-2">Họ tên <span class="text-red-500">*</span></label>
                                    <input type="text" id="name" name="name" required value="{{ Auth::check() ? Auth::user()->full_name : '' }}" placeholder="Họ và tên người nhận" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-brand-action focus:ring-2 focus:ring-brand-action/20 outline-none transition-all">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-brand-text mb-3">Giới tính</label>
                                    <div class="flex gap-6">
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="radio" name="gender" value="nam" checked class="text-brand-action focus:ring-brand-action">
                                            <span>Nam</span>
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input type="radio" name="gender" value="nữ" class="text-brand-action focus:ring-brand-action">
                                            <span>Nữ</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="email" class="block text-sm font-medium text-brand-text mb-2">Email <span class="text-red-500">*</span></label>
                                        <input type="email" id="email" name="email" required value="{{ Auth::check() ? Auth::user()->email : '' }}" placeholder="example@email.com" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-brand-action focus:ring-2 focus:ring-brand-action/20 outline-none transition-all">
                                    </div>
                                    <div>
                                        <label for="phone" class="block text-sm font-medium text-brand-text mb-2">Điện thoại <span class="text-red-500">*</span></label>
                                        <input type="text" id="phone" name="phone" required value="{{ Auth::check() ? Auth::user()->phone : '' }}" placeholder="Số điện thoại liên hệ" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-brand-action focus:ring-2 focus:ring-brand-action/20 outline-none transition-all">
                                    </div>
                                </div>

                                <div>
                                    <label for="address" class="block text-sm font-medium text-brand-text mb-2">Địa chỉ <span class="text-red-500">*</span></label>
                                    <input type="text" id="address" name="address" required value="{{ Auth::check() ? Auth::user()->address : '' }}" placeholder="Địa chỉ giao hàng chi tiết" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-brand-action focus:ring-2 focus:ring-brand-action/20 outline-none transition-all">
                                </div>

                                <div>
                                    <label for="notes" class="block text-sm font-medium text-brand-text mb-2">Ghi chú (Tùy chọn)</label>
                                    <textarea id="notes" name="notes" rows="4" placeholder="Ghi chú thêm về đơn hàng..." class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-brand-action focus:ring-2 focus:ring-brand-action/20 outline-none transition-all resize-none"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="w-full lg:w-5/12 xl:w-1/3">
                        <div class="bg-white rounded-2xl shadow-sm border border-brand-border/30 p-6 lg:p-8 sticky top-24">
                            <h3 class="text-xl font-serif font-bold text-brand-primary border-b border-brand-border/30 pb-4 mb-6 uppercase tracking-widest">Đơn hàng của bạn</h3>
                            
                            <!-- Product List -->
                            <div class="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                                @foreach($cart as $id => $item)
                                <div class="flex gap-4 items-center border-b border-brand-border/10 pb-4 last:border-0 last:pb-0">
                                    <img src="image/product/{{ $item['image'] }}" alt="" class="w-16 h-16 object-cover rounded border border-brand-border/20">
                                    <div class="flex-grow">
                                        <h4 class="font-bold text-brand-text text-sm line-clamp-1">{{ $item['name'] }}</h4>
                                        <div class="text-xs text-brand-text/60 mt-1">SL: {{ $item['qty'] }} x {{ number_format($item['unit_price']) }}đ</div>
                                    </div>
                                    <div class="font-bold text-brand-primary text-sm whitespace-nowrap">
                                        {{ number_format($item['price']) }}đ
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <!-- Totals -->
                            <div class="bg-brand-surface/30 rounded-lg p-4 space-y-3 text-sm text-brand-text mb-6">
                                <div class="flex justify-between items-center">
                                    <span>Tạm tính:</span>
                                    <span class="font-bold">{{ number_format($totalPrice) }} đ</span>
                                </div>

                                @php
                                    $discount = 0;
                                    if(session('coupon')){
                                        $cp = session('coupon');
                                        if($cp['type'] == 'fixed'){
                                            $discount = $cp['value'];
                                        } else {
                                            $discount = ($totalPrice * $cp['value']) / 100;
                                        }
                                    }
                                @endphp

                                @if($discount > 0)
                                <div class="flex justify-between items-center text-red-600">
                                    <span>Giảm giá ({{ session('coupon')['code'] }}):</span>
                                    <span class="font-bold">- {{ number_format($discount) }} đ</span>
                                </div>
                                @endif

                                @php
                                    $shipping_fee = ($totalPrice >= $free_shipping_threshold_value) ? 0 : $shipping_fee_value;
                                    $finalPrice = $totalPrice - $discount + $shipping_fee;
                                @endphp
                                
                                <div class="flex justify-between items-center">
                                    <span>Phí vận chuyển:</span>
                                    @if($shipping_fee == 0)
                                        <span class="text-green-600 font-bold uppercase text-xs tracking-wider">Miễn phí</span>
                                    @else
                                        <span class="text-brand-primary font-bold">{{ number_format($shipping_fee) }} đ</span>
                                    @endif
                                </div>
                                <div class="flex justify-between items-center pt-3 border-t border-brand-border/20">
                                    <span class="text-base font-bold">Thành tiền:</span>
                                    <span class="text-2xl font-bold text-brand-primary">{{ number_format($finalPrice) }} đ</span>
                                </div>
                            </div>

                            <!-- Payment Methods -->
                            <div class="mb-8">
                                <h4 class="font-serif font-bold text-brand-text mb-4 uppercase tracking-widest text-sm">Phương thức thanh toán</h4>
                                
                                <div class="space-y-3">
                                    <label class="block border border-brand-border/30 rounded-lg p-4 cursor-pointer hover:bg-brand-surface/20 transition-colors">
                                        <div class="flex items-center gap-3">
                                            <input type="radio" name="payment_method" value="COD" checked class="text-brand-action focus:ring-brand-action">
                                            <span class="font-bold text-brand-text text-sm">Thanh toán khi nhận hàng (COD)</span>
                                        </div>
                                        <div class="pl-7 mt-2 text-xs text-brand-text/70">
                                            Thanh toán bằng tiền mặt khi nhân viên giao hàng đến.
                                        </div>
                                    </label>

                                    <label class="block border border-brand-border/30 rounded-lg p-4 cursor-pointer hover:bg-brand-surface/20 transition-colors">
                                        <div class="flex items-center gap-3">
                                            <input type="radio" name="payment_method" value="ATM" class="text-brand-action focus:ring-brand-action">
                                            <span class="font-bold text-brand-text text-sm">Chuyển khoản ngân hàng</span>
                                        </div>
                                        <div class="pl-7 mt-2 text-xs text-brand-text/70 hidden" id="bank-info">
                                            Chuyển tiền đến tài khoản:<br>
                                            - Số TK: 123 456 789<br>
                                            - Chủ TK: NGUYEN VAN A<br>
                                            - Ngân hàng: ACB Chi nhánh HCM
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="block w-full text-center bg-brand-action text-white font-bold uppercase tracking-widest py-4 rounded-lg hover:bg-brand-primary transition-colors shadow-md text-sm md:text-base">
                                Hoàn tất đặt hàng
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        @endif
    </div>
</div>

@section('scripts')
<script>
    // Toggle bank info display based on payment method
    $('input[name="payment_method"]').on('change', function() {
        if($(this).val() === 'ATM') {
            $('#bank-info').removeClass('hidden');
        } else {
            $('#bank-info').addClass('hidden');
        }
    });
</script>
<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1; 
        border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #d4af37; 
        border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #b4945a; 
    }
</style>
@endsection
@endsection