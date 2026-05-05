@extends('admin.layout.master')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Sửa Mã giảm giá</h2>
        <p class="text-slate-500 mt-1">Cập nhật thông tin mã code #{{ $coupon->id }}.</p>
    </div>
    <a href="{{ route('admin.coupon.list') }}" class="mt-4 md:mt-0 inline-flex items-center px-6 py-3 bg-white hover:bg-slate-50 text-slate-700 font-bold rounded-xl transition-all border border-slate-200 shadow-sm active:scale-95">
        <i class="fa-solid fa-arrow-left mr-2"></i> Quay lại danh sách
    </a>
</div>

<div class="max-w-4xl">
    <form action="{{ route('admin.coupon.update', $coupon->id) }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        @csrf
        <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-bold text-slate-700 mb-2">Mã Code <span class="text-red-500">*</span></label>
                <input type="text" name="code" value="{{ $coupon->code }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all uppercase">
            </div>

            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-bold text-slate-700 mb-2">Loại giảm giá</label>
                <select name="type" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                    <option value="fixed" {{ $coupon->type == 'fixed' ? 'selected' : '' }}>Giảm số tiền cố định (đ)</option>
                    <option value="percent" {{ $coupon->type == 'percent' ? 'selected' : '' }}>Giảm theo phần trăm (%)</option>
                </select>
            </div>

            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-bold text-slate-700 mb-2">Giá trị giảm <span class="text-red-500">*</span></label>
                <input type="number" name="value" value="{{ $coupon->value }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>

            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-bold text-slate-700 mb-2">Số lượng mã <span class="text-red-500">*</span></label>
                <input type="number" name="quantity" value="{{ $coupon->quantity }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>

            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-bold text-slate-700 mb-2">Ngày hết hạn</label>
                <input type="date" name="expiry_date" value="{{ $coupon->expiry_date }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>

            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-bold text-slate-700 mb-2">Trạng thái</label>
                <select name="status" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                    <option value="1" {{ $coupon->status == 1 ? 'selected' : '' }}>Kích hoạt</option>
                    <option value="0" {{ $coupon->status == 0 ? 'selected' : '' }}>Tạm khóa</option>
                </select>
            </div>
        </div>

        <div class="px-8 py-6 bg-slate-50 border-t border-slate-200 flex justify-end">
            <button type="submit" class="px-10 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-blue-200 active:scale-95">
                Cập nhật mã giảm giá
            </button>
        </div>
    </form>
</div>
@endsection
