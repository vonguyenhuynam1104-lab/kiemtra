@extends('admin.layout.master')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Sửa Loại Sản Phẩm</h2>
        <p class="text-slate-500 mt-1">Cập nhật thông tin cho loại sản phẩm #{{ $category->id }}.</p>
    </div>
    <a href="{{ route('admin.category.list') }}" class="mt-4 md:mt-0 inline-flex items-center px-6 py-3 bg-white hover:bg-slate-50 text-slate-700 font-bold rounded-xl transition-all border border-slate-200 shadow-sm active:scale-95">
        <i class="fa-solid fa-arrow-left mr-2"></i> Quay lại danh sách
    </a>
</div>

<div class="max-w-4xl">
    <form action="{{ route('admin.category.update', $category->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        @csrf
        <div class="p-8 space-y-6">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Tên loại <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ $category->name }}" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Mô tả</label>
                <textarea name="description" rows="4" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">{{ $category->description }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Hình ảnh hiện tại</label>
                @if($category->image)
                    <img src="image/product/{{ $category->image }}" class="w-32 h-32 object-cover rounded-xl border border-slate-200 mb-4 shadow-sm" alt="{{ $category->name }}">
                @else
                    <div class="w-32 h-32 bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 border border-dashed border-slate-300 mb-4">
                        <i class="fa-solid fa-image text-3xl"></i>
                    </div>
                @endif
                
                <label class="block text-sm font-bold text-slate-700 mb-2">Thay đổi hình ảnh</label>
                <input type="file" name="image" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            </div>
        </div>

        <div class="px-8 py-6 bg-slate-50 border-t border-slate-200 flex justify-end">
            <button type="submit" class="px-10 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-blue-200 active:scale-95">
                Cập nhật loại sản phẩm
            </button>
        </div>
    </form>
</div>
@endsection
