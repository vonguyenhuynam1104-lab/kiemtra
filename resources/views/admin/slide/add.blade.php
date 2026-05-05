@extends('admin.layout.master')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Thêm Slide Banner</h2>
        <p class="text-slate-500 mt-1">Tải lên hình ảnh banner mới cho trang chủ.</p>
    </div>
    <a href="{{ route('admin.slide.list') }}" class="mt-4 md:mt-0 inline-flex items-center px-6 py-3 bg-white hover:bg-slate-50 text-slate-700 font-bold rounded-xl transition-all border border-slate-200 shadow-sm active:scale-95">
        <i class="fa-solid fa-arrow-left mr-2"></i> Quay lại danh sách
    </a>
</div>

<div class="max-w-3xl">
    <form action="{{ route('admin.slide.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        @csrf
        <div class="p-8 space-y-6">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Hình ảnh Slide <span class="text-red-500">*</span></label>
                <input type="file" name="image" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="text-xs text-slate-400 mt-2 italic">Lưu ý: Kích thước khuyến nghị 1920x600px để có hiển thị tốt nhất.</p>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Liên kết (Link)</label>
                <input type="text" name="link" placeholder="VD: https://google.com" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                <p class="text-xs text-slate-400 mt-2">Đường dẫn khi khách hàng click vào banner (tùy chọn).</p>
            </div>
        </div>

        <div class="px-8 py-6 bg-slate-50 border-t border-slate-200 flex justify-end">
            <button type="submit" class="px-10 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-blue-200 active:scale-95">
                Lưu Slide
            </button>
        </div>
    </form>
</div>
@endsection
