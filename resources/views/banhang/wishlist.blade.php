@extends('banhang.layout.master')

@section('content')
<div class="bg-brand-surface min-h-screen py-12 lg:py-20">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="flex flex-col items-center text-center mb-12">
            <span class="text-brand-action tracking-widest uppercase text-xs font-bold mb-2">Sản Phẩm Yêu Thích</span>
            <h2 class="text-3xl lg:text-4xl font-serif font-bold text-brand-primary">Danh Sách Yêu Thích</h2>
            <div class="w-16 h-1 bg-brand-action mt-4 mb-2"></div>
            <p class="text-brand-text/60 text-sm">Nơi lưu giữ những sản phẩm bạn quan tâm</p>
        </div>

        @if(count($wishlist) > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($wishlist as $id => $item)
                <div class="group bg-white border border-brand-border rounded-xl overflow-hidden hover:shadow-xl hover:border-brand-action/30 transition-all duration-300 flex flex-col h-full">
                    <div class="relative aspect-[4/5] overflow-hidden bg-slate-50">
                        @if($item['promotion_price'] != 0)
                            <div class="absolute top-3 left-3 bg-red-600 text-white text-[10px] font-bold px-2 py-1 rounded-md shadow-sm z-10 uppercase tracking-wider">Sale</div>
                        @endif
                        <a href="{{ route('chitietsanpham', $id) }}" class="block w-full h-full">
                            <img src="image/product/{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        </a>
                        
                        <div class="absolute top-3 right-3 z-20">
                            <a href="{{ route('wishlist.remove', $id) }}" class="w-8 h-8 bg-white/80 hover:bg-red-500 hover:text-white text-red-500 rounded-full flex items-center justify-center backdrop-blur-sm transition-all shadow-sm" title="Xóa khỏi yêu thích">
                                <i class="fa-solid fa-xmark text-sm"></i>
                            </a>
                        </div>
                    </div>

                    <div class="p-5 flex flex-col flex-grow">
                        <h3 class="font-bold text-brand-text group-hover:text-brand-action transition-colors line-clamp-2 mb-3 h-12 leading-tight">
                            <a href="{{ route('chitietsanpham', $id) }}">{{ $item['name'] }}</a>
                        </h3>
                        
                        <div class="mt-auto">
                            <div class="flex items-baseline gap-2 mb-4">
                                @if($item['promotion_price'] != 0)
                                    <span class="text-brand-action text-lg font-bold">{{ number_format($item['promotion_price']) }}₫</span>
                                    <span class="text-slate-400 text-xs line-through">{{ number_format($item['unit_price']) }}₫</span>
                                @else
                                    <span class="text-brand-text text-lg font-bold">{{ number_format($item['unit_price']) }}₫</span>
                                @endif
                            </div>
                            
                            <a href="{{ route('addToCart', $id) }}" class="flex items-center justify-center gap-2 w-full py-2.5 bg-brand-surface border border-brand-border text-brand-text text-sm font-semibold rounded-lg hover:bg-brand-primary hover:text-white hover:border-brand-primary transition-all duration-300">
                                <i class="fa-solid fa-cart-plus"></i>
                                Thêm vào giỏ
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-3xl p-16 text-center shadow-sm border border-brand-border/30 max-w-2xl mx-auto">
                <div class="w-24 h-24 bg-brand-surface rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa-heart-crack text-4xl text-brand-text/20"></i>
                </div>
                <h3 class="text-2xl font-serif font-bold text-brand-primary mb-4">Danh sách yêu thích trống</h3>
                <p class="text-brand-text/60 mb-8">Hãy khám phá các sản phẩm tuyệt vời của chúng tôi và lưu lại những sản phẩm bạn yêu thích nhé!</p>
                <a href="{{ route('trangchu') }}" class="inline-flex items-center justify-center px-8 py-4 bg-brand-action text-brand-primary font-bold uppercase tracking-widest hover:bg-brand-primary hover:text-white transition-all duration-300 rounded-lg shadow-md">
                    Khám Phá Ngay
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
