@extends('admin.layout.master')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Sửa Người Dùng</h2>
        <p class="text-slate-500 mt-1">Cập nhật thông tin tài khoản cho #{{ $user->id }}.</p>
    </div>
    <a href="{{ route('admin.user.list') }}" class="mt-4 md:mt-0 inline-flex items-center px-6 py-3 bg-white hover:bg-slate-50 text-slate-700 font-bold rounded-xl transition-all border border-slate-200 shadow-sm active:scale-95">
        <i class="fa-solid fa-arrow-left mr-2"></i> Quay lại danh sách
    </a>
</div>

<div class="max-w-4xl">
    <form action="{{ route('admin.user.update', $user->id) }}" method="POST" class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        @csrf
        <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-bold text-slate-700 mb-2">Họ tên <span class="text-red-500">*</span></label>
                <input type="text" name="full_name" value="{{ $user->full_name }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>

            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-bold text-slate-700 mb-2">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ $user->email }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>

            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-bold text-slate-700 mb-2">Số điện thoại</label>
                <input type="text" name="phone" value="{{ $user->phone }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>

            <div class="col-span-2 md:col-span-1">
                <label class="block text-sm font-bold text-slate-700 mb-2">Quyền hạn</label>
                <select name="level" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                    <option value="0" {{ $user->level == 0 ? 'selected' : '' }}>Khách hàng</option>
                    <option value="1" {{ $user->level == 1 ? 'selected' : '' }}>Quản trị viên (Admin)</option>
                </select>
            </div>

            <div class="col-span-2">
                <label class="block text-sm font-bold text-slate-700 mb-2">Địa chỉ</label>
                <input type="text" name="address" value="{{ $user->address }}" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>

            <div class="col-span-2">
                <div class="p-4 bg-amber-50 border border-amber-100 rounded-xl">
                    <label class="block text-sm font-bold text-amber-800 mb-2">Mật khẩu mới (Để trống nếu không muốn đổi)</label>
                    <input type="password" name="password" class="w-full px-4 py-3 rounded-xl border border-amber-200 focus:ring-2 focus:ring-amber-500 outline-none transition-all">
                </div>
            </div>
        </div>

        <div class="px-8 py-6 bg-slate-50 border-t border-slate-200 flex justify-end">
            <button type="submit" class="px-10 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-blue-200 active:scale-95">
                Cập nhật tài khoản
            </button>
        </div>
    </form>
</div>
@endsection
