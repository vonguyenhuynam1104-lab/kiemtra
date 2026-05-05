@extends('admin.layout.master')

@section('content')
<div class="mb-10">
    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Dashboard Overview</h2>
    <p class="text-slate-500 mt-1">Hệ thống quản lý bán hàng ModernShop.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
    <!-- Sản phẩm Card -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex items-center space-x-5 hover:shadow-md transition-shadow">
        <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-box-open text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Sản phẩm</p>
            <h3 class="text-3xl font-bold text-slate-900 mt-0.5">{{ $product_count }}</h3>
        </div>
    </div>

    <!-- Người dùng Card -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex items-center space-x-5 hover:shadow-md transition-shadow">
        <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-users text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Người dùng</p>
            <h3 class="text-3xl font-bold text-slate-900 mt-0.5">{{ $user_count }}</h3>
        </div>
    </div>

    <!-- Loại sản phẩm Card -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex items-center space-x-5 hover:shadow-md transition-shadow">
        <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-2xl flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-tags text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Loại sản phẩm</p>
            <h3 class="text-3xl font-bold text-slate-900 mt-0.5">{{ $type_count }}</h3>
        </div>
    </div>

    <!-- Đơn hàng Card -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex items-center space-x-5 hover:shadow-md transition-shadow">
        <div class="w-14 h-14 bg-orange-100 text-orange-600 rounded-2xl flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-cart-shopping text-2xl"></i>
        </div>
        <div>
            <p class="text-sm font-semibold text-slate-500 uppercase tracking-wider">Đơn hàng</p>
            <h3 class="text-3xl font-bold text-slate-900 mt-0.5">{{ $bill_count }}</h3>
        </div>
    </div>
</div>

<div class="mt-12 grid grid-cols-1 lg:grid-cols-2 gap-8">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
        <h3 class="text-xl font-bold text-slate-900 mb-6 flex items-center">
            <i class="fa-solid fa-chart-line mr-3 text-blue-600"></i> Hoạt động gần đây
        </h3>
        <div class="space-y-6">
            <p class="text-slate-500 italic">Tính năng đang được cập nhật...</p>
        </div>
    </div>
    
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
        <h3 class="text-xl font-bold text-slate-900 mb-6 flex items-center">
            <i class="fa-solid fa-circle-info mr-3 text-emerald-600"></i> Thông báo hệ thống
        </h3>
        <div class="p-4 bg-blue-50 border border-blue-100 rounded-xl text-blue-800 text-sm">
            <p class="font-bold mb-1">Chào mừng bạn đến với ModernShop Admin!</p>
            <p>Hệ thống đã được nâng cấp lên giao diện mới. Nếu có bất kỳ vấn đề gì, vui lòng liên hệ kỹ thuật.</p>
        </div>
    </div>
</div>
@endsection
