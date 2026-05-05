@extends('admin.layout.master')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Quản lý đơn hàng</h2>
        <p class="text-slate-500 mt-1">Theo dõi và quản lý các đơn đặt hàng từ khách hàng.</p>
    </div>
</div>

<!-- Alerts -->
@if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl mb-8 flex items-center shadow-sm">
        <i class="fa-solid fa-circle-check text-emerald-500 mr-3 text-xl"></i>
        <span class="font-semibold">{{ session('success') }}</span>
    </div>
@endif

<!-- Order Tabs -->
<div class="mb-8 border-b border-slate-200">
    <div class="flex flex-wrap gap-2 -mb-px">
        @php
            $currentStatus = isset($status) ? $status : 'all';
            $tabs = [
                'all' => ['label' => 'Tất cả', 'icon' => 'fa-list'],
                '0' => ['label' => 'Mới / Chờ xử lý', 'icon' => 'fa-clock'],
                '1' => ['label' => 'Đã xác nhận', 'icon' => 'fa-check-circle'],
                '2' => ['label' => 'Đang giao', 'icon' => 'fa-truck'],
                '3' => ['label' => 'Hoàn thành', 'icon' => 'fa-circle-check'],
                '4' => ['label' => 'Đã hủy', 'icon' => 'fa-circle-xmark'],
            ];
        @endphp
        @foreach($tabs as $key => $tab)
            <a href="{{ route('admin.order.list', ['status' => $key]) }}" 
               class="flex items-center gap-2 px-6 py-3 border-b-2 font-bold text-sm transition-all {{ $currentStatus == $key ? 'border-blue-600 text-blue-600 bg-blue-50/50' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300' }}">
                <i class="fa-solid {{ $tab['icon'] }}"></i>
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Mã ĐH</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Khách hàng</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Ngày đặt</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Tổng tiền</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Thanh toán</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Trạng thái</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($bills as $b)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-blue-600">
                        #{{ $b->id }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400 border border-slate-200 uppercase text-xs font-bold">
                                {{ substr($b->customer ? $b->customer->name : 'N', 0, 1) }}
                            </div>
                            <div>
                                <div class="font-bold text-slate-900">{{ $b->customer ? $b->customer->name : 'N/A' }}</div>
                                <div class="text-[10px] text-slate-400 uppercase font-semibold tracking-tighter">{{ $b->customer ? $b->customer->phone_number : '' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 font-medium">
                        {{ $b->date_order }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="font-extrabold text-slate-900">{{ number_format($b->total) }} <span class="text-[10px] text-slate-400">VND</span></div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if(strtolower($b->payment) == 'atm' || strtolower($b->payment) == 'vnpay')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-100 uppercase tracking-widest">
                                <i class="fa-solid fa-credit-card mr-1"></i> {{ $b->payment }}
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-100 uppercase tracking-widest">
                                <i class="fa-solid fa-money-bill-1 mr-1"></i> {{ $b->payment }}
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($b->status == 0)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-100 uppercase tracking-widest">Chờ xử lý</span>
                        @elseif($b->status == 1)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-100 uppercase tracking-widest">Đã xác nhận</span>
                        @elseif($b->status == 2)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-50 text-indigo-600 border border-indigo-100 uppercase tracking-widest">Đang giao</span>
                        @elseif($b->status == 3)
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-100 uppercase tracking-widest">Hoàn thành</span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-100 uppercase tracking-widest">Đã hủy</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right space-x-1">
                        <a href="{{ route('admin.order.detail', $b->id) }}" class="p-2.5 text-blue-600 hover:bg-blue-50 rounded-xl transition-colors inline-block" title="Xem chi tiết">
                            <i class="fa-solid fa-eye text-lg"></i>
                        </a>
                        <a href="{{ route('admin.order.delete', $b->id) }}" class="p-2.5 text-red-600 hover:bg-red-50 rounded-xl transition-colors inline-block" onclick="return confirm('Bạn có chắc chắn muốn xóa đơn hàng này? Thao tác này không thể hoàn tác.')" title="Xóa">
                            <i class="fa-solid fa-trash-can text-lg"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($bills->hasPages())
    <div class="p-6 bg-slate-50/50 border-t border-slate-100">
        {{ $bills->links() }}
    </div>
    @endif
</div>
@endsection
