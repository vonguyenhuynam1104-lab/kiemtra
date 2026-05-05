@extends('admin.layout.master')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Quản lý Mã giảm giá</h2>
        <p class="text-slate-500 mt-1">Tạo và quản lý các chương trình khuyến mãi cho khách hàng.</p>
    </div>
    <a href="{{ route('admin.coupon.add') }}" class="mt-4 md:mt-0 inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-blue-200 active:scale-95">
        <i class="fa-solid fa-plus mr-2"></i> Thêm mã mới
    </a>
</div>

@if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl mb-8 flex items-center shadow-sm">
        <i class="fa-solid fa-circle-check text-emerald-500 mr-3 text-xl"></i>
        <span class="font-semibold">{{ session('success') }}</span>
    </div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Mã code</th>
                <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Loại</th>
                <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Giá trị</th>
                <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Số lượng</th>
                <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Ngày hết hạn</th>
                <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-right">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($coupons as $c)
            <tr class="hover:bg-slate-50/50 transition-colors">
                <td class="px-6 py-4 text-sm font-bold text-slate-900">{{ $c->code }}</td>
                <td class="px-6 py-4 text-sm text-slate-600 font-medium">
                    {{ $c->type == 'fixed' ? 'Giảm tiền mặt' : 'Giảm phần trăm' }}
                </td>
                <td class="px-6 py-4 text-sm text-slate-900 font-bold">
                    {{ number_format($c->value) }}{{ $c->type == 'fixed' ? 'đ' : '%' }}
                </td>
                <td class="px-6 py-4 text-sm text-slate-600">
                    {{ $c->quantity }}
                </td>
                <td class="px-6 py-4 text-sm text-slate-500">
                    {{ $c->expiry_date ? date('d/m/Y', strtotime($c->expiry_date)) : 'Không thời hạn' }}
                </td>
                <td class="px-6 py-4 text-right space-x-1">
                    <a href="{{ route('admin.coupon.edit', $c->id) }}" class="p-2.5 text-blue-600 hover:bg-blue-50 rounded-xl transition-colors inline-block" title="Sửa">
                        <i class="fa-solid fa-pen-to-square text-lg"></i>
                    </a>
                    <a href="{{ route('admin.coupon.delete', $c->id) }}" class="p-2.5 text-red-600 hover:bg-red-50 rounded-xl transition-colors inline-block" onclick="return confirm('Xóa mã giảm giá này?')" title="Xóa">
                        <i class="fa-solid fa-trash-can text-lg"></i>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $coupons->links() }}
    </div>
</div>
@endsection
