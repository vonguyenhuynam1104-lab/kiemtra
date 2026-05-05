@extends('admin.layout.master')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Sửa Slide Banner</h2>
        <p class="text-slate-500 mt-1">Cập nhật thông tin và hình ảnh cho banner #{{ $slide->id }}.</p>
    </div>
    <a href="{{ route('admin.slide.list') }}" class="mt-4 md:mt-0 inline-flex items-center px-6 py-3 bg-white hover:bg-slate-50 text-slate-700 font-bold rounded-xl transition-all border border-slate-200 shadow-sm active:scale-95">
        <i class="fa-solid fa-arrow-left mr-2"></i> Quay lại danh sách
    </a>
</div>

<div class="max-w-3xl">
    <form action="{{ route('admin.slide.update', $slide->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        @csrf
        <div class="p-8 space-y-6">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Hình ảnh hiện tại</label>
                <img src="image/slide/{{ $slide->image }}" class="w-full max-h-48 object-cover rounded-xl border border-slate-200 mb-4 shadow-sm" alt="Slide">
                
                <label class="block text-sm font-bold text-slate-700 mb-2">Thay đổi hình ảnh (Tùy chọn)</label>
                <input type="file" name="image" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Liên kết (Link)</label>
                <input type="text" name="link" value="{{ $slide->link }}" placeholder="VD: https://google.com" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>
        </div>

        <div class="px-8 py-6 bg-slate-50 border-t border-slate-200 flex justify-end">
            <button type="submit" class="px-10 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-blue-200 active:scale-95">
                Cập nhật Slide
            </button>
        </div>
    </form>
</div>
@endsection
