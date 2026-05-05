<div class="group bg-white border border-brand-border rounded-xl overflow-hidden hover:shadow-xl hover:border-brand-action/30 transition-all duration-300 flex flex-col h-full">
    <!-- Image Container -->
    <div class="relative aspect-[4/5] overflow-hidden bg-slate-50">
        @if($item->promotion_price != 0)
            <div class="absolute top-3 left-3 bg-red-600 text-white text-[10px] font-bold px-2 py-1 rounded-md shadow-sm z-10 uppercase tracking-wider">Sale</div>
        @endif
        <a href="{{ route('chitietsanpham', $item->id) }}" class="block w-full h-full">
            <img src="{{ asset('image/product/'.$item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
        </a>
        
        <!-- Quick Action Overlay -->
        <div class="absolute inset-x-0 bottom-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300 bg-gradient-to-t from-black/60 to-transparent flex justify-center gap-2">
            <a href="{{ route('chitietsanpham', $item->id) }}" class="w-10 h-10 bg-white text-brand-primary rounded-full flex items-center justify-center hover:bg-brand-action hover:text-white transition-all shadow-lg" title="Xem chi tiết">
                <i class="fa-solid fa-magnifying-glass text-sm"></i>
            </a>
            <a href="{{ route('wishlist.add', $item->id) }}" class="w-10 h-10 bg-white text-red-500 rounded-full flex items-center justify-center hover:bg-red-500 hover:text-white transition-all shadow-lg" title="Yêu thích">
                <i class="fa-solid fa-heart text-sm"></i>
            </a>
        </div>
    </div>

    <!-- Product Info -->
    <div class="p-5 flex flex-col flex-grow">
        <h3 class="font-bold text-brand-text group-hover:text-brand-action transition-colors line-clamp-2 mb-3 h-12 leading-tight">
            <a href="{{ route('chitietsanpham', $item->id) }}">{{ $item->name }}</a>
        </h3>
        
        <div class="mt-auto">
            <div class="flex items-baseline gap-2 mb-4">
                @if($item->promotion_price != 0)
                    <span class="text-brand-action text-lg font-bold">{{ number_format($item->promotion_price) }}₫</span>
                    <span class="text-slate-400 text-xs line-through">{{ number_format($item->unit_price) }}₫</span>
                @else
                    <span class="text-brand-text text-lg font-bold">{{ number_format($item->unit_price) }}₫</span>
                @endif
            </div>
            
            <a href="{{ route('addToCart', $item->id) }}" class="flex items-center justify-center gap-2 w-full py-2.5 bg-brand-surface border border-brand-border text-brand-text text-sm font-semibold rounded-lg hover:bg-brand-primary hover:text-white hover:border-brand-primary transition-all duration-300">
                <i class="fa-solid fa-cart-plus"></i>
                Thêm vào giỏ
            </a>
        </div>
    </div>
</div>
