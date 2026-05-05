@extends('admin.layout.master')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Cấu hình hệ thống</h2>
        <p class="text-slate-500 mt-1">Quản lý các thiết lập chung của toàn bộ website.</p>
    </div>
</div>

@if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl mb-8 flex items-center shadow-sm">
        <i class="fa-solid fa-circle-check text-emerald-500 mr-3 text-xl"></i>
        <span class="font-semibold">{{ session('success') }}</span>
    </div>
@endif

<div class="max-w-2xl">
    <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        @csrf
        
        <div class="space-y-6">
            <div>
                <label for="shipping_fee" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider">Phí vận chuyển mặc định (đ)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fa-solid fa-truck text-slate-400"></i>
                    </div>
                    <input type="number" id="shipping_fee" name="shipping_fee" 
                           value="{{ $shipping_fee ? $shipping_fee->value : 30000 }}" 
                           class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-lg"
                           placeholder="30000">
                </div>
            </div>

            <div>
                <label for="free_shipping_threshold" class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wider">Định mức Miễn phí vận chuyển (đ)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fa-solid fa-hand-holding-dollar text-slate-400"></i>
                    </div>
                    <input type="number" id="free_shipping_threshold" name="free_shipping_threshold" 
                           value="{{ $free_shipping_threshold ? $free_shipping_threshold->value : 500000 }}" 
                           class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all font-bold text-lg"
                           placeholder="500000">
                </div>
                <p class="text-xs text-slate-400 mt-2 italic">Lưu ý: Nếu tổng tiền đơn hàng (trước ship) lớn hơn hoặc bằng mức này, khách sẽ được miễn phí vận chuyển.</p>
            </div>

            <div class="pt-6">
                <button type="submit" class="flex items-center justify-center gap-2 w-full md:w-auto px-8 py-3.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-600/20 active:scale-95 transition-all">
                    <i class="fa-solid fa-save"></i>
                    Lưu cấu hình
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
