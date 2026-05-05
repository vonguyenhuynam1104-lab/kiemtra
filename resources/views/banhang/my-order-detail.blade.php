@extends('banhang.layout.master')

@section('content')
<div class="bg-brand-surface min-h-screen py-12 lg:py-20">
    <div class="container mx-auto px-4 lg:px-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-action/10 text-brand-action text-[10px] font-black uppercase tracking-widest border border-brand-action/20">
                    Mã đơn hàng: #{{ $bill->id }}
                </div>
                <h2 class="text-3xl lg:text-4xl font-serif font-bold text-brand-primary tracking-tight">Chi tiết đơn hàng</h2>
                <p class="text-slate-500 font-medium">Đặt ngày {{ date('d/m/Y', strtotime($bill->date_order)) }}</p>
            </div>
            <a href="{{ route('my_orders') }}" class="inline-flex items-center px-6 py-3 bg-white text-brand-text font-bold uppercase tracking-widest text-xs rounded-xl shadow-sm border border-brand-border/30 hover:bg-brand-surface transition-all active:scale-95">
                <i class="fa-solid fa-arrow-left mr-2"></i> Quay lại lịch sử
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
            <!-- Order Tracking -->
            <div class="lg:col-span-3 bg-white rounded-3xl shadow-sm border border-brand-border/30 p-8 overflow-hidden relative">
                <div class="absolute top-0 right-0 w-32 h-32 bg-brand-action/5 rounded-full -translate-y-16 translate-x-16"></div>
                
                <h3 class="text-lg font-bold text-brand-primary mb-8 uppercase tracking-widest flex items-center gap-3">
                    <i class="fa-solid fa-truck-fast text-brand-action"></i>
                    Trạng thái đơn hàng
                </h3>

                @php
                    $status = $bill->status;
                    $steps = [
                        ['label' => 'Chờ xử lý', 'icon' => 'fa-clock'],
                        ['label' => 'Đã xác nhận', 'icon' => 'fa-check-circle'],
                        ['label' => 'Đang giao', 'icon' => 'fa-truck'],
                        ['label' => 'Hoàn thành', 'icon' => 'fa-box-open']
                    ];
                    if($status == 4) {
                        $steps = [['label' => 'Đã hủy', 'icon' => 'fa-times-circle', 'color' => 'bg-red-500']];
                    }
                @endphp

                <div class="relative flex items-center justify-between max-w-4xl mx-auto px-4">
                    @if($status < 4)
                        <!-- Progress Line -->
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-full h-1 bg-slate-100 rounded-full z-0"></div>
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1 bg-brand-action rounded-full z-0 transition-all duration-1000" style="width: {{ ($status / 3) * 100 }}%"></div>
                        
                        @foreach($steps as $index => $step)
                            <div class="relative z-10 flex flex-col items-center">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center border-4 border-white shadow-md transition-all duration-500 {{ $status >= $index ? 'bg-brand-action text-white scale-110' : 'bg-slate-200 text-slate-400' }}">
                                    <i class="fa-solid {{ $step['icon'] }} text-sm"></i>
                                </div>
                                <span class="absolute top-full mt-3 text-[10px] font-black uppercase tracking-widest whitespace-nowrap {{ $status >= $index ? 'text-brand-action' : 'text-slate-400' }}">
                                    {{ $step['label'] }}
                                </span>
                            </div>
                        @endforeach
                    @else
                        <div class="w-full py-4 bg-red-50 rounded-2xl border border-red-100 flex items-center justify-center gap-4">
                            <i class="fa-solid fa-times-circle text-red-500 text-2xl"></i>
                            <span class="text-red-700 font-bold uppercase tracking-widest">Đơn hàng này đã bị hủy</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Customer & Delivery Info -->
            <div class="lg:col-span-1 space-y-8">
                <div class="bg-white rounded-3xl shadow-sm border border-brand-border/30 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-brand-border/10">
                        <h3 class="font-bold text-brand-primary uppercase tracking-widest text-xs">Thông tin nhận hàng</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex flex-col">
                            <span class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1">Người nhận</span>
                            <span class="font-bold text-brand-text">{{ $bill->customer->name }}</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1">Số điện thoại</span>
                            <span class="font-bold text-brand-text">{{ $bill->customer->phone_number }}</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1">Địa chỉ</span>
                            <span class="font-medium text-brand-text">{{ $bill->customer->address }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-brand-primary text-white rounded-3xl shadow-xl p-8 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -translate-y-16 translate-x-16"></div>
                    <h3 class="font-bold uppercase tracking-widest text-xs mb-6 opacity-60">Tóm tắt thanh toán</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center text-sm">
                            <span class="opacity-70">Phương thức</span>
                            <span class="font-bold tracking-wider">{{ $bill->payment }}</span>
                        </div>
                        <div class="border-t border-white/10 pt-4">
                            <span class="opacity-70 text-xs block mb-1 uppercase tracking-widest">Tổng tiền</span>
                            <div class="text-3xl font-serif font-bold text-brand-action">
                                {{ number_format($bill->total) }}<span class="text-sm ml-1 font-sans">₫</span>
                            </div>
                        </div>
                        <div class="bg-white/10 rounded-2xl p-4 mt-6">
                            <p class="text-xs italic opacity-80 leading-relaxed">
                                <i class="fa-solid fa-info-circle mr-2"></i>
                                {{ $bill->note ?: 'Đơn hàng đang được hệ thống xử lý. Cảm ơn quý khách đã mua sắm!' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product List -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-3xl shadow-sm border border-brand-border/30 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-brand-border/10">
                        <h3 class="font-bold text-brand-primary uppercase tracking-widest text-xs">Sản phẩm đã đặt</h3>
                    </div>
                    <div class="divide-y divide-brand-border/10">
                        @foreach($bill->bill_detail as $detail)
                        <div class="p-6 flex flex-col sm:flex-row items-center gap-6 group">
                            <div class="w-24 h-24 rounded-2xl overflow-hidden border border-brand-border/30 flex-shrink-0 group-hover:shadow-lg transition-all duration-500">
                                @if($detail->product)
                                    <img src="{{ asset('image/product/'.$detail->product->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" alt="">
                                @else
                                    <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-300">
                                        <i class="fa-solid fa-image text-2xl"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-grow text-center sm:text-left">
                                <h4 class="font-bold text-brand-primary text-lg mb-1 group-hover:text-brand-action transition-colors">
                                    {{ $detail->product ? $detail->product->name : 'Sản phẩm không khả dụng' }}
                                </h4>
                                <div class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">ID: #{{ $detail->id_product }}</div>
                                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-4">
                                    <span class="px-3 py-1 bg-brand-surface rounded-full text-xs font-bold text-brand-text">Số lượng: {{ $detail->quantity }}</span>
                                    <span class="text-brand-action font-bold">{{ number_format($detail->unit_price) }}₫</span>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-xs font-black uppercase text-slate-400 tracking-widest mb-1">Thành tiền</div>
                                <div class="text-xl font-bold text-brand-primary">{{ number_format($detail->quantity * $detail->unit_price) }}₫</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="bg-slate-50 p-8 flex justify-between items-center border-t border-brand-border/10">
                        <span class="font-bold text-brand-primary uppercase tracking-widest text-sm">Tổng cộng</span>
                        <div class="text-3xl font-serif font-bold text-red-600">
                            {{ number_format($bill->total) }}<span class="text-sm ml-1 font-sans">₫</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
