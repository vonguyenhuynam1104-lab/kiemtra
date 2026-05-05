@extends('admin.layout.master')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Thêm sản phẩm mới</h2>
        <p class="text-slate-500 mt-1">Điền các thông tin dưới đây để tạo sản phẩm mới trong hệ thống.</p>
    </div>
    <a href="{{ route('admin.product.list') }}" class="mt-4 md:mt-0 inline-flex items-center px-6 py-3 bg-white hover:bg-slate-50 text-slate-700 font-bold rounded-xl transition-all border border-slate-200 shadow-sm active:scale-95">
        <i class="fa-solid fa-arrow-left mr-2"></i> Quay lại danh sách
    </a>
</div>

<div class="max-w-4xl">
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 px-6 py-4 rounded-2xl mb-8 shadow-sm">
            <div class="flex items-center mb-2">
                <i class="fa-solid fa-triangle-exclamation text-red-500 mr-2"></i>
                <span class="font-bold">Có lỗi xảy ra, vui lòng kiểm tra lại:</span>
            </div>
            <ul class="list-disc list-inside text-sm space-y-1 ml-6">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Tên sản phẩm -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Tên sản phẩm <span class="text-red-500">*</span></label>
                    <input type="text" name="name" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-medium text-slate-900" placeholder="Nhập tên sản phẩm..." required value="{{ old('name') }}">
                </div>

                <!-- Loại sản phẩm -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Loại sản phẩm <span class="text-red-500">*</span></label>
                    <select name="id_type" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-medium text-slate-900 appearance-none bg-no-repeat bg-[right_1rem_center]" style="background-image: url('data:image/svg+xml;charset=utf-8,%3Csvg xmlns=%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22 fill=%22none%22 viewBox=%220%200%2020%2020%22%3E%3Cpath stroke=%22%236B7280%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%221.5%22 d=%22m6%208%204%204%204-4%22%2F%3E%3C%2Fsvg%3E')" required>
                        <option value="" disabled selected>Chọn loại sản phẩm</option>
                        @foreach($types as $t)
                        <option value="{{ $t->id }}" {{ old('id_type') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Đơn vị -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Đơn vị tính</label>
                    <input type="text" name="unit" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-medium text-slate-900" placeholder="VD: cái, hộp, kg..." value="{{ old('unit') }}">
                </div>

                <!-- Giá gốc -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Giá niêm yết (VND) <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs uppercase">VND</span>
                        <input type="number" name="unit_price" class="w-full pl-14 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-black text-slate-900" placeholder="0" required value="{{ old('unit_price') }}">
                    </div>
                </div>

                <!-- Giá khuyến mãi -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Giá khuyến mãi (nếu có)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs uppercase">VND</span>
                        <input type="number" name="promotion_price" class="w-full pl-14 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all font-black text-emerald-600" placeholder="0" value="{{ old('promotion_price') }}">
                    </div>
                </div>

                <!-- Hình ảnh -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Hình ảnh sản phẩm <span class="text-red-500">*</span></label>
                    <div class="flex items-center justify-center w-full">
                        <label class="flex flex-col items-center justify-center w-full h-40 border-2 border-slate-300 border-dashed rounded-2xl cursor-pointer bg-slate-50 hover:bg-slate-100 transition-colors">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i class="fa-solid fa-cloud-arrow-up text-3xl text-slate-400 mb-3"></i>
                                <p class="mb-2 text-sm text-slate-500 font-semibold">Nhấp để tải lên hoặc kéo thả</p>
                                <p class="text-xs text-slate-400">PNG, JPG hoặc JPEG (Tối đa 2MB)</p>
                            </div>
                            <input type="file" name="image" class="hidden" required onchange="updateFileName(this)">
                        </label>
                    </div>
                    <div id="file-name" class="mt-2 text-sm text-blue-600 font-bold text-center"></div>
                </div>

                <!-- Tùy chọn -->
                <div class="md:col-span-2">
                    <label class="flex items-center cursor-pointer group">
                        <div class="relative">
                            <input type="checkbox" name="new" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </div>
                        <span class="ml-3 text-sm font-bold text-slate-700 group-hover:text-slate-900 transition-colors">Sản phẩm mới / Nổi bật</span>
                    </label>
                </div>

                <!-- Mô tả -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Mô tả sản phẩm</label>
                    <textarea name="description" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-medium text-slate-900 min-h-[150px]" placeholder="Nhập mô tả chi tiết về sản phẩm...">{{ old('description') }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-slate-100">
                <a href="{{ route('admin.product.list') }}" class="px-6 py-3 text-slate-600 font-bold hover:text-slate-900 transition-colors">Hủy bỏ</a>
                <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-blue-600/20 active:scale-95 flex items-center">
                    <i class="fa-solid fa-save mr-2"></i> Lưu sản phẩm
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
