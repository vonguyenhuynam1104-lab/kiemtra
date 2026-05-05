@extends('admin.layout.master')

@section('content')
<div class="mb-8 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-slate-800">Quản lý Liên hệ</h2>
        <p class="text-slate-500 text-sm">Danh sách khách hàng gửi tin nhắn liên hệ</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
                <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">ID</th>
                <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Khách hàng</th>
                <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Nội dung</th>
                <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500">Trạng thái</th>
                <th class="px-6 py-4 text-xs font-bold uppercase tracking-wider text-slate-500 text-right">Hành động</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-sm">
            @foreach($contacts as $contact)
            <tr class="hover:bg-slate-50/50 transition-colors">
                <td class="px-6 py-4 font-medium text-slate-900">#{{ $contact->id }}</td>
                <td class="px-6 py-4">
                    <div class="font-bold text-slate-900">{{ $contact->name }}</div>
                    <div class="text-xs text-slate-500">{{ $contact->email }}</div>
                </td>
                <td class="px-6 py-4 max-w-xs">
                    <div class="truncate text-slate-600" title="{{ $contact->message }}">{{ $contact->message }}</div>
                    @if($contact->reply)
                        <div class="mt-1 text-xs text-blue-600 italic">Phản hồi: {{ Str::limit($contact->reply, 50) }}</div>
                    @endif
                </td>
                <td class="px-6 py-4">
                    @if($contact->status == 1)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <span class="w-1 h-1 mr-1.5 rounded-full bg-green-500"></span> Đã phản hồi
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                            <span class="w-1 h-1 mr-1.5 rounded-full bg-amber-500"></span> Chờ xử lý
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 text-right space-x-2">
                    <button onclick="openReplyModal({{ $contact->id }}, '{{ $contact->name }}', '{{ $contact->message }}')" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Phản hồi">
                        <i class="fa-solid fa-reply"></i>
                    </button>
                    <a href="{{ route('admin.contact.delete', $contact->id) }}" onclick="return confirm('Xóa liên hệ này?')" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Xóa">
                        <i class="fa-solid fa-trash"></i>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="px-6 py-4 border-t border-slate-100">
        {{ $contacts->links() }}
    </div>
</div>

<!-- Reply Modal -->
<div id="replyModal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50">
            <h3 class="font-bold text-slate-800 text-lg">Phản hồi khách hàng</h3>
            <button onclick="closeReplyModal()" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="replyForm" method="POST" action="">
            @csrf
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Khách hàng</label>
                    <div id="customerName" class="text-slate-900 font-medium"></div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Tin nhắn của khách</label>
                    <div id="customerMessage" class="p-3 bg-slate-50 rounded-lg text-sm text-slate-600 border border-slate-100 italic"></div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nội dung phản hồi</label>
                    <textarea name="reply" rows="4" required class="w-full px-4 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 outline-none transition-all" placeholder="Nhập nội dung gửi tới khách hàng..."></textarea>
                </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-3">
                <button type="button" onclick="closeReplyModal()" class="px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-200 rounded-lg transition-colors">Hủy</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition-colors">Gửi phản hồi</button>
            </div>
        </form>
    </div>
</div>

<script>
function openReplyModal(id, name, message) {
    document.getElementById('customerName').innerText = name;
    document.getElementById('customerMessage').innerText = '"' + message + '"';
    document.getElementById('replyForm').action = "{{ url('admin/lienhe/reply') }}/" + id;
    document.getElementById('replyModal').classList.remove('hidden');
}

function closeReplyModal() {
    document.getElementById('replyModal').classList.add('hidden');
}
</script>
@endsection
