@extends('banhang.layout.master')

@section('content')
<div class="bg-brand-surface min-h-screen py-12 lg:py-20">
    <div class="container mx-auto px-4 lg:px-8">
        
        <div class="flex flex-col items-center text-center mb-12">
            <span class="text-brand-action tracking-widest uppercase text-xs font-bold mb-2">Danh mục</span>
            <h2 class="text-3xl lg:text-4xl font-serif font-bold text-brand-primary">{{ $loaisp->name ?? 'Tất cả sản phẩm' }}</h2>
            <div class="w-16 h-1 bg-brand-action mt-4 mb-2"></div>
            <div class="text-sm text-brand-text/60 mt-2 flex items-center gap-2">
                <a href="{{ route('trangchu') }}" class="hover:text-brand-primary transition-colors">Trang chủ</a>
                <span>/</span>
                <span class="text-brand-action">{{ $loaisp->name ?? 'Sản phẩm' }}</span>
            </div>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar -->
            <div class="w-full lg:w-1/4">
                <div class="bg-white rounded-xl shadow-sm border border-brand-border/30 p-6 sticky top-24">
                    <h3 class="text-lg font-serif font-bold text-brand-primary border-b border-brand-border/30 pb-4 mb-4 uppercase tracking-widest">Danh mục</h3>
                    <ul class="space-y-2">
                        @foreach($loai_sp as $loai)
                        <li>
                            <a href="{{ route('loaisanpham', $loai->id) }}" class="block py-2 px-3 rounded-md transition-colors {{ isset($loaisp) && $loaisp->id == $loai->id ? 'bg-brand-action text-white font-bold' : 'text-brand-text/80 hover:bg-brand-surface hover:text-brand-primary' }}">
                                {{ $loai->name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Product List -->
            <div class="w-full lg:w-3/4">
                <div class="flex justify-between items-center mb-6">
                    <h4 class="text-xl font-serif font-bold text-brand-text">{{ $loaisp->name ?? 'Sản phẩm' }}</h4>
                    <p class="text-brand-text/60 text-sm">Tìm thấy {{ $products->total() }} sản phẩm</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($products as $sp)
                        @include('banhang.layout.product_card', ['item' => $sp])
                    @endforeach
                </div>
                
                <div class="mt-12 flex justify-center">
                    {{ $products->links("pagination::tailwind") }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
