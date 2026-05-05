@extends('admin.layout.master')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Thêm loại sản phẩm</h2>
        <p class="text-slate-500 mt-1">Tạo danh mục mới để phân loại các sản phẩm của bạn.</p>
    </div>
    <a href="{{ route('admin.category.list') }}" class="mt-4 md:mt-0 inline-flex items-center px-6 py-3 bg-white hover:bg-slate-50 text-slate-700 font-bold rounded-xl transition-all border border-slate-200 shadow-sm active:scale-95">
        <i class="fa-solid fa-arrow-left mr-2"></i> Quay lại danh sách
    </a>
</div>

<div class="max-w-2xl">
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 px-6 py-4 rounded-2xl mb-8 shadow-sm">
            <ul class="list-disc list-inside text-sm font-bold">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <form action="{{ route('admin.category.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Tên loại sản phẩm <span class="text-red-500">*</span></label>
                <input type="text" name="name" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-medium text-slate-900" placeholder="VD: Điện tử, Thời trang..." required value="{{ old('name') }}">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Hình ảnh đại diện</label>
                <div class="flex items-center justify-center w-full">
                    <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-slate-300 border-dashed rounded-2xl cursor-pointer bg-slate-50 hover:bg-slate-100 transition-colors">
                        <div class="flex flex-col items-center justify-center pt-2 pb-3">
                            <i class="fa-solid fa-image text-2xl text-slate-400 mb-2"></i>
                            <p class="mb-1 text-xs text-slate-500 font-semibold text-center px-4">Nhấp để tải lên hình ảnh minh họa cho danh mục</p>
                        </div>
                        <input type="file" name="image" class="hidden" onchange="updateFileName(this)">
                    </label>
                </div>
                <div id="file-name" class="mt-2 text-sm text-blue-600 font-bold text-center"></div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Mô tả danh mục</label>
                <textarea name="description" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-medium text-slate-900 min-h-[120px]" placeholder="Nhập một vài dòng mô tả về danh mục này...">{{ old('description') }}</textarea>
            </div>

            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-slate-100">
                <a href="{{ route('admin.category.list') }}" class="px-6 py-3 text-slate-600 font-bold hover:text-slate-900 transition-colors">Hủy bỏ</a>
                <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-blue-600/20 active:scale-95 flex items-center">
                    <i class="fa-solid fa-plus mr-2"></i> Tạo danh mục
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function updateFileName(input) {
        const fileName = input.files[0]?.name;
        document.getElementById('file-name').textContent = fileName ? 'Đã chọn: ' + fileName : '';
    }
</script>
@endsection
