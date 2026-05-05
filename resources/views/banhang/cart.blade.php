@extends('banhang.layout.master')

@section('content')
<div class="bg-brand-surface min-h-screen py-12 lg:py-20">
    <div class="container mx-auto px-4 lg:px-8">
        
        <div class="flex flex-col items-center text-center mb-12">
            <span class="text-brand-action tracking-widest uppercase text-xs font-bold mb-2">Shopping Cart</span>
            <h2 class="text-3xl lg:text-4xl font-serif font-bold text-brand-primary">Giỏ hàng của bạn</h2>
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

        @if(empty($cart))
            <div class="max-w-md mx-auto text-center py-16 bg-white rounded-2xl shadow-sm border border-brand-border/30">
                <i class="fa fa-shopping-basket text-6xl text-brand-action mb-6"></i>
                <h3 class="text-xl font-serif font-bold text-brand-text mb-4">Giỏ hàng trống</h3>
                <p class="text-brand-text/60 mb-8">Bạn chưa thêm sản phẩm nào vào giỏ hàng.</p>
                <a href="{{route('trangchu')}}" class="inline-block px-8 py-3 bg-brand-action text-white font-bold uppercase tracking-widest rounded hover:bg-brand-primary transition-colors text-sm">
                    Tiếp tục mua sắm
                </a>
            </div>
        @else
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Cart Items -->
                <div class="w-full lg:w-2/3">
                    <form action="{{ route('giohang.update') }}" method="POST">
                        @csrf
                        <div class="bg-white rounded-2xl shadow-sm border border-brand-border/30 overflow-hidden">
                            <!-- Desktop Header -->
                            <div class="hidden md:grid grid-cols-12 gap-4 p-4 border-b border-brand-border/30 bg-brand-surface/50 text-sm font-bold uppercase tracking-widest text-brand-primary">
                                <div class="col-span-6">Sản phẩm</div>
                                <div class="col-span-2 text-center">Đơn giá</div>
                                <div class="col-span-2 text-center">Số lượng</div>
                                <div class="col-span-2 text-right">Tổng</div>
                            </div>

                            <!-- Items -->
                            <div class="divide-y divide-brand-border/30">
                                @foreach($cart as $id => $item)
                                <div class="p-4 md:p-6 grid grid-cols-1 md:grid-cols-12 gap-4 items-center group">
                                    <!-- Mobile Remove -->
                                    <div class="md:hidden flex justify-end">
                                        <a href="{{route('giohang.remove', $id)}}" class="text-red-400 hover:text-red-600 p-2" onclick="return confirm('Bạn có muốn xóa sản phẩm này?')"><i class="fa fa-trash"></i></a>
                                    </div>
                                    
                                    <div class="col-span-1 md:col-span-6 flex gap-4 items-center">
                                        <a href="{{route('giohang.remove', $id)}}" class="hidden md:block text-red-400 hover:text-red-600 transition-colors" title="Xóa" onclick="return confirm('Bạn có muốn xóa sản phẩm này?')">
                                            <i class="fa fa-times-circle text-xl"></i>
                                        </a>
                                        <img src="image/product/{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-20 h-20 object-cover rounded border border-brand-border/20">
                                        <a href="{{route('chitietsanpham', $id)}}" class="font-serif font-bold text-brand-text hover:text-brand-primary transition-colors text-lg">{{ $item['name'] }}</a>
                                    </div>
                                    
                                    <div class="col-span-1 md:col-span-2 text-center text-brand-text/70 md:font-medium">
                                        <span class="md:hidden inline-block w-24 font-bold">Đơn giá:</span> 
                                        {{ number_format($item['unit_price']) }} đ
                                    </div>
                                    
                                    <div class="col-span-1 md:col-span-2 flex justify-start md:justify-center items-center">
                                        <span class="md:hidden inline-block w-24 font-bold">Số lượng:</span>
                                        <div class="flex items-center border border-brand-border/50 rounded-lg overflow-hidden w-20">
                                            <input type="number" name="qty[{{ $id }}]" value="{{ $item['qty'] }}" min="1" class="w-full h-8 text-center text-sm font-bold bg-transparent outline-none">
                                        </div>
                                    </div>
                                    
                                    <div class="col-span-1 md:col-span-2 text-left md:text-right font-bold text-brand-primary">
                                        <span class="md:hidden inline-block w-24 font-bold text-brand-text">Tổng:</span>
                                        {{ number_format($item['price']) }} đ
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <!-- Coupon & Actions -->
                            <div class="p-6 bg-brand-surface/20 border-t border-brand-border/30 flex flex-col sm:flex-row justify-between items-center gap-4">
                                <div class="flex w-full sm:w-auto gap-4">
                                    <button type="submit" class="px-6 py-2 bg-brand-primary text-white font-bold uppercase text-xs rounded hover:bg-brand-action transition-colors whitespace-nowrap">Cập nhật giỏ hàng</button>
                                    <a href="{{route('giohang.clear')}}" class="px-6 py-2 border border-red-400 text-red-500 font-bold uppercase text-xs rounded hover:bg-red-500 hover:text-white transition-colors whitespace-nowrap" onclick="return confirm('Bạn có muốn xóa toàn bộ giỏ hàng?')">Xóa hết</a>
                                </div>
                                <a href="{{route('trangchu')}}" class="text-sm font-bold text-brand-text hover:text-brand-primary transition-colors uppercase tracking-widest"><i class="fa fa-arrow-left mr-2"></i> Tiếp tục mua sắm</a>
                            </div>
                        </div>
                    </form>

                    <!-- Coupon Section -->
                    <div class="mt-8 bg-white rounded-2xl shadow-sm border border-brand-border/30 p-6">
                        <h3 class="text-lg font-serif font-bold text-brand-primary mb-4">Mã giảm giá</h3>
                        <form action="{{ route('giohang.coupon') }}" method="POST" class="flex gap-4">
                            @csrf
                            <input type="text" name="coupon_code" placeholder="Nhập mã giảm giá..." class="flex-grow px-4 py-2 rounded border border-brand-border/50 outline-none focus:border-brand-action transition-colors">
                            <button type="submit" class="px-6 py-2 bg-brand-primary text-white font-bold uppercase text-xs rounded hover:bg-brand-action transition-colors">Áp dụng</button>
                        </form>
                        @if(session('coupon'))
                            <div class="mt-4 flex justify-between items-center p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                <span class="text-sm font-medium text-blue-700">Mã đang áp dụng: <strong>{{ session('coupon')['code'] }}</strong></span>
                                <a href="{{ route('giohang.coupon.remove') }}" class="text-red-500 hover:text-red-700 text-sm font-bold"><i class="fa fa-times-circle mr-1"></i> Gỡ bỏ</a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="w-full lg:w-1/3">
                    <div class="bg-white rounded-2xl shadow-sm border border-brand-border/30 p-6 lg:p-8 sticky top-24">
                        <h3 class="text-xl font-serif font-bold text-brand-primary border-b border-brand-border/30 pb-4 mb-6 uppercase tracking-widest">Tổng đơn hàng</h3>
                        
                        <div class="space-y-4 text-sm text-brand-text mb-6">
                            <div class="flex justify-between items-center pb-4 border-b border-brand-border/20">
                                <span>Số lượng sản phẩm:</span>
                                <span class="font-bold">{{ $totalQty }}</span>
                            </div>
                            <div class="flex justify-between items-center pb-4 border-b border-brand-border/20">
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
                                
                                // Tính phí ship dựa trên định mức
                                $shipping_fee = ($totalPrice >= $free_shipping_threshold_value) ? 0 : $shipping_fee_value;
                                $finalPrice = $totalPrice - $discount + $shipping_fee;
                            @endphp

                            @if($discount > 0)
                            <div class="flex justify-between items-center pb-4 border-b border-brand-border/20 text-red-600">
                                <span>Giảm giá:</span>
                                <span class="font-bold">- {{ number_format($discount) }} đ</span>
                            </div>
                            @endif

                            <div class="flex justify-between items-center pb-4 border-b border-brand-border/20">
                                <span>Phí vận chuyển:</span>
                                @if($shipping_fee == 0)
                                    <span class="text-green-600 font-bold uppercase text-xs tracking-wider">Miễn phí</span>
                                @else
                                    <span class="font-bold">{{ number_format($shipping_fee) }} đ</span>
                                @endif
                            </div>
                            
                            @if($shipping_fee > 0)
                                <p class="text-[10px] text-slate-400 italic mb-4">Mua thêm <strong>{{ number_format($free_shipping_threshold_value - $totalPrice) }} đ</strong> để được Miễn phí vận chuyển!</p>
                            @endif

                            <div class="flex justify-between items-center pt-2">
                                <span class="text-base font-bold">Thành tiền:</span>
                                <span class="text-2xl font-bold text-brand-primary">{{ number_format($finalPrice) }} đ</span>
                            </div>
                        </div>
                        
                        <a href="{{route('dathang')}}" class="block w-full text-center bg-brand-action text-white font-bold uppercase tracking-widest py-4 rounded hover:bg-brand-primary transition-colors shadow-md">
                            Tiến hành thanh toán
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
