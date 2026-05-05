@extends('banhang.layout.master')

@section('content')
<div class="bg-brand-surface min-h-screen py-12 lg:py-20">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="flex flex-col items-center text-center mb-12">
            <span class="text-brand-action tracking-widest uppercase text-xs font-bold mb-2">Kết Quả Tìm Kiếm</span>
            <h2 class="text-3xl lg:text-4xl font-serif font-bold text-brand-primary">Từ khóa: "{{$key}}"</h2>
            <div class="w-16 h-1 bg-brand-action mt-4 mb-2"></div>
            <p class="text-brand-text/60 text-sm">Tìm thấy {{count($product)}} sản phẩm</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($product as $new)
                @include('banhang.layout.product_card', ['item' => $new])
            @endforeach
        </div>
        
        <div class="mt-12 flex justify-center">
            {{ $product->appends(['key' => $key])->links("pagination::tailwind") }}
        </div>
    </div>
</div>
@endsection
