@extends('banhang.layout.master')

@section('content')
<div class="bg-brand-surface min-h-screen py-12 lg:py-16">
    <div class="container mx-auto px-4 lg:px-8">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-sm text-brand-text/60 mb-8">
            <a href="{{route('trangchu')}}" class="hover:text-brand-primary transition-colors">Trang chủ</a>
            <span>/</span>
            <a href="#" class="hover:text-brand-primary transition-colors">Sản phẩm</a>
            <span>/</span>
            <span class="text-brand-action font-medium">{{$sanpham->name}}</span>
        </div>

        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Product Images -->
            <div class="w-full lg:w-1/2">
                <div class="bg-white rounded-2xl shadow-sm border border-brand-border/30 overflow-hidden relative">
                    @if($sanpham->promotion_price != 0)
                        <div class="absolute top-4 right-4 bg-red-500 text-white text-sm font-bold px-3 py-1 rounded z-10">Sale</div>
                    @endif
                    <img src="image/product/{{$sanpham->image}}" alt="{{$sanpham->name}}" class="w-full object-cover">
                </div>
            </div>

            <!-- Product Info -->
            <div class="w-full lg:w-1/2 flex flex-col justify-center">
                <span class="text-brand-action tracking-widest uppercase text-xs font-bold mb-2">ModernShop Exclusive</span>
                <h1 class="text-3xl lg:text-4xl font-serif font-bold text-brand-primary mb-4">{{$sanpham->name}}</h1>
                
                <div class="text-2xl font-bold mb-6">
                    @if($sanpham->promotion_price == 0)
                        <span class="text-brand-primary">{{number_format($sanpham->unit_price)}} đ</span>
                    @else
                        <span class="text-brand-text/40 line-through text-lg mr-3">{{number_format($sanpham->unit_price)}} đ</span>
                        <span class="text-brand-primary">{{number_format($sanpham->promotion_price)}} đ</span>
                    @endif
                </div>

                <div class="text-brand-text/80 leading-relaxed mb-8 border-y border-brand-border/30 py-6">
                    {{$sanpham->description}}
                </div>

                <!-- Add to cart -->
                <div class="flex flex-col sm:flex-row gap-4 mb-8">
                    <a href="{{route('addToCart', $sanpham->id)}}" class="flex-1 bg-brand-action text-brand-primary font-bold uppercase tracking-widest py-4 rounded hover:bg-brand-primary hover:text-white transition-colors text-center flex items-center justify-center gap-2">
                        <i class="fa fa-shopping-cart"></i> Thêm vào giỏ hàng
                    </a>
                </div>

                <!-- Accordion/Tabs simplified -->
                <div class="space-y-4">
                    <div class="border border-brand-border/30 rounded-lg p-4 bg-white">
                        <h4 class="font-bold text-brand-text mb-2"><i class="fa fa-info-circle text-brand-action mr-2"></i> Chi tiết sản phẩm</h4>
                        <p class="text-sm text-brand-text/70">{{$sanpham->description}}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-20">
            <h3 class="text-2xl font-serif font-bold text-brand-primary border-b border-brand-border/30 pb-4 mb-8 text-center uppercase tracking-widest">Sản phẩm tương tự</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($sp_tuongtu as $sptt)
                    @include('banhang.layout.product_card', ['item' => $sptt])
                @endforeach
            </div>
            
            <div class="mt-8 flex justify-center">
                {{$sp_tuongtu->links("pagination::tailwind")}}
            </div>
        </div>
    </div>
</div>
@endsection
