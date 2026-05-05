@extends('admin.layout.master')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Danh sách loại sản phẩm</h2>
        <p class="text-slate-500 mt-1">Phân loại sản phẩm giúp khách hàng dễ dàng tìm kiếm.</p>
    </div>
    <a href="{{ route('admin.category.add') }}" class="mt-4 md:mt-0 inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl transition-all shadow-lg shadow-blue-600/20 active:scale-95">
        <i class="fa-solid fa-plus mr-2"></i> Thêm loại mới
    </a>
</div>

<!-- Alerts -->
@if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl mb-8 flex items-center shadow-sm">
        <i class="fa-solid fa-circle-check text-emerald-500 mr-3 text-xl"></i>
        <span class="font-semibold">{{ session('success') }}</span>
    </div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Hành động</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Loại sản phẩm</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Mô tả</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($categories as $c)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center space-x-1">
                            <a href="{{ route('admin.category.edit', $c->id) }}" class="p-2.5 text-blue-600 hover:bg-blue-50 rounded-xl transition-colors" title="Sửa">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="{{ route('admin.category.delete', $c->id) }}" class="p-2.5 text-red-600 hover:bg-red-50 rounded-xl transition-colors" onclick="return confirm('Xóa loại sản phẩm sẽ ảnh hưởng đến các sản phẩm thuộc loại này. Bạn chắc chắn muốn xóa?')" title="Xóa">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0 w-14 h-14 rounded-xl overflow-hidden bg-slate-100 border border-slate-200">
                                <img src="{{ asset('image/product/'.$c->image) }}" class="w-full h-full object-cover" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($c->name) }}&color=7F9CF5&background=EBF4FF'">
                            </div>
                            <div>
                                <div class="font-bold text-slate-900 line-clamp-1">{{ $c->name }}</div>
                                <div class="text-xs font-medium text-slate-500 mt-0.5 tracking-tight">ID: #{{ $c->id }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-slate-600 leading-relaxed line-clamp-2 max-w-md">
                            {{ $c->description ?: 'Không có mô tả cho loại sản phẩm này.' }}
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($categories->hasPages())
    <div class="p-6 bg-slate-50/50 border-t border-slate-100">
        {{ $categories->links() }}
    </div>
    @endif
</div>
@endsection
