@extends('admin.layout.master')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Chi tiết đơn hàng #{{ $bill->id }}</h2>
        <p class="text-slate-500 mt-1">Xem thông tin chi tiết về khách hàng và các sản phẩm đã đặt.</p>
    </div>
    <a href="{{ route('admin.order.list') }}" class="mt-4 md:mt-0 inline-flex items-center px-6 py-3 bg-white hover:bg-slate-50 text-slate-700 font-bold rounded-xl transition-all border border-slate-200 shadow-sm active:scale-95">
        <i class="fa-solid fa-arrow-left mr-2"></i> Quay lại danh sách
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
    <!-- Customer Info -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 px-6 py-4 border-b border-slate-200 flex items-center">
            <i class="fa-solid fa-user-tag text-blue-600 mr-3 text-lg"></i>
            <h3 class="font-bold text-slate-800 uppercase tracking-wider text-sm">Thông tin khách hàng</h3>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-50 pb-3">
                <span class="text-slate-500 text-sm font-medium">Họ tên</span>
                <span class="text-slate-900 font-bold">{{ $bill->customer->name }}</span>
            </div>
            <div class="flex items-center justify-between border-b border-slate-50 pb-3">
                <span class="text-slate-500 text-sm font-medium">Giới tính</span>
                <span class="text-slate-900 font-semibold">{{ $bill->customer->gender }}</span>
            </div>
            <div class="flex items-center justify-between border-b border-slate-50 pb-3">
                <span class="text-slate-500 text-sm font-medium">Email</span>
                <span class="text-slate-900 font-semibold">{{ $bill->customer->email }}</span>
            </div>
            <div class="flex items-center justify-between border-b border-slate-50 pb-3">
                <span class="text-slate-500 text-sm font-medium">Số điện thoại</span>
                <span class="text-slate-900 font-bold text-blue-600">{{ $bill->customer->phone_number }}</span>
            </div>
            <div class="flex items-start justify-between border-b border-slate-50 pb-3">
                <span class="text-slate-500 text-sm font-medium flex-shrink-0">Địa chỉ</span>
                <span class="text-slate-900 font-semibold text-right ml-4">{{ $bill->customer->address }}</span>
            </div>
            <div class="pt-2">
                <span class="text-slate-500 text-sm font-medium block mb-1">Ghi chú từ khách hàng:</span>
                <div class="bg-slate-50 rounded-lg p-3 text-slate-700 text-sm italic border border-slate-100 italic">
                    {{ $bill->customer->note ?: 'Không có ghi chú' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Order Info -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-slate-50 px-6 py-4 border-b border-slate-200 flex items-center">
            <i class="fa-solid fa-file-invoice-dollar text-emerald-600 mr-3 text-lg"></i>
            <h3 class="font-bold text-slate-800 uppercase tracking-wider text-sm">Thông tin hóa đơn</h3>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-50 pb-3">
                <span class="text-slate-500 text-sm font-medium">Ngày đặt hàng</span>
                <span class="text-slate-900 font-bold">{{ $bill->date_order }}</span>
            </div>
            <div class="flex items-center justify-between border-b border-slate-50 pb-3">
                <span class="text-slate-500 text-sm font-medium">Tổng tiền</span>
                <span class="text-2xl font-black text-red-600 tracking-tight">{{ number_format($bill->total) }} <span class="text-xs">VND</span></span>
            </div>
            <div class="flex items-center justify-between border-b border-slate-50 pb-3">
                <span class="text-slate-500 text-sm font-medium">Phương thức thanh toán</span>
                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-blue-50 text-blue-600 border border-blue-100">
                    {{ $bill->payment }}
                </span>
            </div>
            <div class="pt-4">
                <span class="text-slate-500 text-sm font-medium block mb-3">Cập nhật trạng thái đơn hàng:</span>
                <form action="{{ route('admin.order.update_status', $bill->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-2 gap-2">
                        <select name="status" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            <option value="0" {{ $bill->status == 0 ? 'selected' : '' }}>Chờ xử lý</option>
                            <option value="1" {{ $bill->status == 1 ? 'selected' : '' }}>Đã xác nhận</option>
                            <option value="2" {{ $bill->status == 2 ? 'selected' : '' }}>Đang giao hàng</option>
                            <option value="3" {{ $bill->status == 3 ? 'selected' : '' }}>Đã hoàn thành</option>
                            <option value="4" {{ $bill->status == 4 ? 'selected' : '' }}>Đã hủy</option>
                        </select>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold uppercase tracking-widest px-4 py-2 rounded-lg transition-colors shadow-sm">
                            Cập nhật
                        </button>
                    </div>
                </form>
            </div>
            <div class="pt-4">
                <span class="text-slate-500 text-sm font-medium block mb-1">Ghi chú nội bộ / Phản hồi:</span>
                <div class="bg-emerald-50 rounded-lg p-3 text-emerald-800 text-sm font-medium border border-emerald-100">
                    {{ $bill->note ?: 'Đơn hàng đang được xử lý.' }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Items -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-10">
    <div class="bg-slate-50 px-6 py-4 border-b border-slate-200">
        <h3 class="font-bold text-slate-800 uppercase tracking-wider text-sm">Danh sách sản phẩm đã đặt</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Sản phẩm</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-center">Số lượng</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Đơn giá</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">Thành tiền</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($bill->bill_detail as $detail)
                <tr class="hover:bg-slate-50/30 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0 w-12 h-12 rounded-lg overflow-hidden bg-slate-100 border border-slate-200">
                                @if($detail->product)
                                    <img src="{{ asset('image/product/'.$detail->product->image) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                                        <i class="fa-solid fa-image"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <div class="font-bold text-slate-900">{{ $detail->product ? $detail->product->name : 'Sản phẩm không khả dụng' }}</div>
                                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">SKU: {{ $detail->id_product }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-slate-100 text-slate-900 font-bold text-sm">
                            {{ $detail->quantity }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap font-medium text-slate-600">
                        {{ number_format($detail->unit_price) }} <span class="text-[10px]">VND</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right font-black text-slate-900">
                        {{ number_format($detail->quantity * $detail->unit_price) }} <span class="text-[10px] text-slate-400">VND</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-slate-50/50">
                <tr class="border-t-2 border-slate-200">
                    <td colspan="3" class="px-6 py-6 text-right font-bold text-slate-500 uppercase tracking-widest text-sm">Tổng cộng đơn hàng:</td>
                    <td class="px-6 py-6 text-right font-black text-3xl text-red-600 tracking-tighter">
                        {{ number_format($bill->total) }} <span class="text-xs uppercase font-bold align-top mt-1">VND</span>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
