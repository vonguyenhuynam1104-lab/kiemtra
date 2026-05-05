@extends('banhang.layout.master')

@section('content')
<div class="bg-brand-surface min-h-screen py-12 lg:py-20">
    <div class="container mx-auto px-4 lg:px-8">
        <div class="flex flex-col items-center text-center mb-12">
            <span class="text-brand-action tracking-widest uppercase text-xs font-bold mb-2">Lịch Sử Mua Hàng</span>
            <h2 class="text-3xl lg:text-4xl font-serif font-bold text-brand-primary">Đơn Hàng Của Tôi</h2>
            <div class="w-16 h-1 bg-brand-action mt-4 mb-2"></div>
        </div>

        <div class="max-w-5xl mx-auto">
            @if(count($bills) > 0)
                <div class="bg-white rounded-2xl shadow-sm border border-brand-border/30 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 border-b border-brand-border/30 text-xs font-bold uppercase tracking-widest text-brand-primary">
                            <tr>
                                <th class="px-6 py-4">Mã Đơn Hàng</th>
                                <th class="px-6 py-4">Ngày Đặt</th>
                                <th class="px-6 py-4">Tổng Tiền</th>
                                <th class="px-6 py-4">Thanh Toán</th>
                                <th class="px-6 py-4">Trạng Thái</th>
                                <th class="px-6 py-4 text-center">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-border/10 text-sm">
                            @foreach($bills as $b)
                            <tr class="hover:bg-brand-surface/30 transition-colors">
                                <td class="px-6 py-4 font-bold text-brand-action">#{{ $b->id }}</td>
                                <td class="px-6 py-4 text-brand-text/70">{{ $b->date_order }}</td>
                                <td class="px-6 py-4 font-bold text-brand-primary">{{ number_format($b->total) }}₫</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded bg-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-600 border border-slate-200">
                                        {{ $b->payment }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($b->status == 0)
                                        <span class="px-2 py-1 rounded bg-amber-50 text-[10px] font-bold uppercase tracking-wider text-amber-600 border border-amber-100">Chờ xử lý</span>
                                    @elseif($b->status == 1)
                                        <span class="px-2 py-1 rounded bg-blue-50 text-[10px] font-bold uppercase tracking-wider text-blue-600 border border-blue-100">Đã xác nhận</span>
                                    @elseif($b->status == 2)
                                        <span class="px-2 py-1 rounded bg-indigo-50 text-[10px] font-bold uppercase tracking-wider text-indigo-600 border border-indigo-100">Đang giao</span>
                                    @elseif($b->status == 3)
                                        <span class="px-2 py-1 rounded bg-emerald-50 text-[10px] font-bold uppercase tracking-wider text-emerald-600 border border-emerald-100">Hoàn thành</span>
                                    @else
                                        <span class="px-2 py-1 rounded bg-rose-50 text-[10px] font-bold uppercase tracking-wider text-rose-600 border border-rose-100">Đã hủy</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('my_order_detail', $b->id) }}" class="inline-flex items-center px-4 py-2 bg-brand-primary text-white text-[10px] font-black uppercase tracking-widest rounded-lg hover:bg-brand-action transition-all active:scale-95 shadow-md shadow-slate-200">
                                        Chi tiết
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="bg-white rounded-2xl p-16 text-center shadow-sm border border-brand-border/30">
                    <div class="w-20 h-20 bg-brand-surface rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-box-open text-3xl text-brand-text/20"></i>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-brand-primary mb-4">Bạn chưa có đơn hàng nào</h3>
                    <p class="text-brand-text/60 mb-8">Hãy bắt đầu mua sắm để nhận được những ưu đãi tốt nhất từ chúng tôi.</p>
                    <a href="{{ route('trangchu') }}" class="inline-flex items-center justify-center px-8 py-3 bg-brand-action text-brand-primary font-bold uppercase tracking-widest hover:bg-brand-primary hover:text-white transition-all duration-300 rounded-lg">
                        Mua Sắm Ngay
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
