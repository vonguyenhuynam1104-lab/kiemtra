@extends('admin.layout.master')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Danh sách sản phẩm</h2>
        <p class="text-slate-500 mt-1">Quản lý kho hàng và thông tin sản phẩm của bạn.</p>
    </div>
    <a href="{{ route('admin.product.add') }}" class="mt-4 md:mt-0 inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-blue-600/20 active:scale-95">
        <i class="fa-solid fa-plus mr-2"></i> Thêm sản phẩm
    </a>
</div>

<!-- Alerts -->
@if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl mb-8 flex items-center shadow-sm">
        <i class="fa-solid fa-circle-check text-emerald-500 mr-3 text-xl"></i>
        <span class="font-semibold">{{ session('success') }}</span>
    </div>
@endif
@if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-800 px-6 py-4 rounded-2xl mb-8 flex items-center shadow-sm">
        <i class="fa-solid fa-circle-xmark text-red-500 mr-3 text-xl"></i>
        <span class="font-semibold">{{ session('error') }}</span>
    </div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Hành động</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Sản phẩm</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Phân loại</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Giá niêm yết</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Khuyến mãi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($products as $p)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('admin.product.edit', $p->id) }}" class="p-2.5 text-blue-600 hover:bg-blue-50 rounded-xl transition-colors" title="Chỉnh sửa">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="{{ route('admin.product.delete', $p->id) }}" class="p-2.5 text-red-600 hover:bg-red-50 rounded-xl transition-colors" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này? Thao tác này không thể hoàn tác.')" title="Xóa">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0 w-14 h-14 rounded-xl overflow-hidden bg-slate-100 border border-slate-200">
                                <img src="{{ asset('image/product/'.$p->image) }}" class="w-full h-full object-cover" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($p->name) }}&color=7F9CF5&background=EBF4FF'">
                            </div>
                            <div>
                                <div class="font-bold text-slate-900 line-clamp-1">{{ $p->name }}</div>
                                <div class="text-xs font-medium text-slate-500 mt-0.5 tracking-tight">ID: #{{ $p->id }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200 uppercase tracking-tighter">
                            {{ $p->product_type ? $p->product_type->name : 'Chưa phân loại' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-bold text-slate-900">{{ number_format($p->unit_price) }} <span class="text-[10px] text-slate-400">VND</span></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($p->promotion_price > 0)
                            <div class="font-bold text-emerald-600">{{ number_format($p->promotion_price) }} <span class="text-[10px] opacity-70">VND</span></div>
                        @else
                            <span class="text-slate-400 text-xs italic font-medium">Không áp dụng</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="p-6 bg-slate-50/50 border-t border-slate-100">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
