@extends('banhang.layout.master')

@section('content')
<!-- Hero Slider -->
<div class="swiper main-slider h-[500px] lg:h-[650px] overflow-hidden">
    <div class="swiper-wrapper">
        @foreach($slide as $s)
        <div class="swiper-slide relative">
            <!-- Background Image -->
            <div class="absolute inset-0">
                <img src="{{ asset('image/slide/'.$s->image) }}" class="w-full h-full object-cover" alt="Banner">
            </div>
        </div>
        @endforeach
    </div>
    <!-- Add Pagination -->
    <div class="swiper-pagination"></div>
    <!-- Add Navigation Buttons -->
    <div class="swiper-button-next !text-white !w-14 !h-14 !bg-black/20 hover:!bg-black/40 !backdrop-blur-md !rounded-full shadow-lg transition-all hidden md:flex after:!content-['']">
        <i class="fa-solid fa-chevron-right text-xl"></i>
    </div>
    <div class="swiper-button-prev !text-white !w-14 !h-14 !bg-black/20 hover:!bg-black/40 !backdrop-blur-md !rounded-full shadow-lg transition-all hidden md:flex after:!content-['']">
        <i class="fa-solid fa-chevron-left text-xl"></i>
    </div>
</div>

<!-- Main Content -->
<div class="bg-brand-surface">
    <!-- Sản Phẩm Mới -->
    <section id="new-products" class="py-16 lg:py-24">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="flex flex-col items-center text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-brand-text mb-4">Sản Phẩm Mới</h2>
                <div class="w-12 h-1 bg-brand-action rounded-full"></div>
                <p class="mt-4 text-slate-500 text-sm font-medium tracking-wide uppercase">Khám phá những sản phẩm vừa cập bến</p>
                <p class="text-slate-400 text-xs mt-2">Tìm thấy {{count($new_product)}} sản phẩm</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($new_product as $item)
                    @include('banhang.layout.product_card', ['item' => $item])
                @endforeach
            </div>
            
            <div class="mt-12 flex justify-center">
                {{ $new_product->links("pagination::tailwind") }}
            </div>
        </div>
    </section>

    <!-- Sản Phẩm Khuyến Mãi -->
    @if(count($sanpham_khuyenmai) > 0)
    <section class="py-16 lg:py-24 bg-white border-y border-brand-border/30 relative overflow-hidden">
        <div class="absolute right-0 top-0 w-1/3 h-full bg-brand-primary/5 -skew-x-12 transform translate-x-1/2"></div>
        <div class="container mx-auto px-4 lg:px-8 relative z-10">
            <div class="flex flex-col items-center text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-brand-text mb-4">Sản Phẩm Khuyến Mãi</h2>
                <div class="w-12 h-1 bg-brand-action rounded-full"></div>
                <p class="mt-4 text-slate-500 text-sm font-medium tracking-wide uppercase">Ưu đãi hấp dẫn không thể bỏ lỡ</p>
                <p class="text-slate-400 text-xs mt-2">Tìm thấy {{count($sanpham_khuyenmai)}} sản phẩm</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($sanpham_khuyenmai as $item)
                    @include('banhang.layout.product_card', ['item' => $item])
                @endforeach
            </div>
            
            <div class="mt-12 flex justify-center">
                {{ $sanpham_khuyenmai->links("pagination::tailwind") }}
            </div>
        </div>
    </section>
    @endif

    <!-- Tất Cả Sản Phẩm -->
    <section class="py-16 lg:py-24">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="flex flex-col items-center text-center mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-brand-text mb-4">Tất Cả Sản Phẩm</h2>
                <div class="w-12 h-1 bg-brand-action rounded-full"></div>
                <p class="mt-4 text-slate-500 text-sm font-medium tracking-wide uppercase">Bộ sưu tập đầy đủ của chúng tôi</p>
                <p class="text-slate-400 text-xs mt-2">Tìm thấy {{$all_product->total()}} sản phẩm</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($all_product as $item)
                    @include('banhang.layout.product_card', ['item' => $item])
                @endforeach
            </div>
            
            <div class="mt-12 flex justify-center">
                {{ $all_product->links("pagination::tailwind") }}
            </div>
        </div>
    </section>
</div>
@endsection

@section('styles')
<style>
    .swiper-pagination-bullet-active {
        background: #2563eb !important;
        width: 24px !important;
        border-radius: 4px !important;
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var swiper = new Swiper(".main-slider", {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
                dynamicBullets: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            on: {
                init: function () {
                    document.querySelectorAll('.swiper-slide-active .slide-content').forEach(el => {
                        el.classList.add('!translate-y-0', '!opacity-100');
                    });
                },
                slideChangeTransitionStart: function () {
                    document.querySelectorAll('.slide-content').forEach(el => {
                        el.classList.remove('!translate-y-0', '!opacity-100');
                    });
                },
                slideChangeTransitionEnd: function () {
                    document.querySelectorAll('.swiper-slide-active .slide-content').forEach(el => {
                        el.classList.add('!translate-y-0', '!opacity-100');
                    });
                }
            }
        });
    });
</script>
@endsection
