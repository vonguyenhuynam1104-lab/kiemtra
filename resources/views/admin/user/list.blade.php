@extends('admin.layout.master')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-10">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Danh sách người dùng</h2>
        <p class="text-slate-500 mt-1">Quản lý tài khoản người dùng và phân quyền hệ thống.</p>
    </div>
</div>

<!-- Alerts -->
@if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl mb-8 flex items-center shadow-sm">
        <i class="fa-solid fa-circle-check text-emerald-500 mr-3 text-xl"></i>
        <span class="font-semibold">{{ session('success') }}</span>
    </div>
@endif
@if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-800 px-6 py-4 rounded-2xl mb-8 flex items-center shadow-sm">
        <i class="fa-solid fa-circle-xmark text-red-500 mr-3 text-xl"></i>
        <span class="font-semibold">{{ session('error') }}</span>
    </div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">ID</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Người dùng</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Quyền hạn</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest">Ngày tạo</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-widest text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $u)
                <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-slate-400">
                        #{{ $u->id }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 border border-slate-200 overflow-hidden">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($u->full_name) }}&background=f1f5f9&color=64748b" alt="{{ $u->full_name }}">
                            </div>
                            <div>
                                <div class="font-bold text-slate-900">{{ $u->full_name }}</div>
                                <div class="text-xs text-slate-500">{{ $u->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($u->level == 1)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-700 border border-blue-200 uppercase tracking-tighter">
                                <i class="fa-solid fa-user-shield mr-1.5"></i> Admin
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200 uppercase tracking-tighter">
                                <i class="fa-solid fa-user mr-1.5"></i> Thành viên
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                        {{ $u->created_at ? $u->created_at->format('d/m/Y H:i') : 'N/A' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right space-x-1">
                        <a href="{{ route('admin.user.edit', $u->id) }}" class="p-2.5 text-blue-600 hover:bg-blue-50 rounded-xl transition-colors inline-block" title="Sửa">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <a href="{{ route('admin.user.delete', $u->id) }}" class="p-2.5 text-red-600 hover:bg-red-50 rounded-xl transition-colors inline-block" onclick="return confirm('Bạn có chắc chắn muốn xóa người dùng này? Thao tác này không thể hoàn tác.')" title="Xóa">
                            <i class="fa-solid fa-trash-can"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="p-6 bg-slate-50/50 border-t border-slate-100">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection
