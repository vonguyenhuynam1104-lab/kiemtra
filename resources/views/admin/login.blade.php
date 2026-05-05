<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập Quản trị - ModernShop</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            primary: '#1e293b',
                            action: '#2563eb',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex items-center justify-center p-4">
    
    <div class="max-w-md w-full">
        <!-- Logo / Branding -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-black text-slate-900 tracking-tighter">ModernShop</h1>
            <p class="text-blue-600 font-bold uppercase tracking-[0.2em] text-xs mt-1">Hệ thống quản trị</p>
        </div>

        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200 border border-slate-100 overflow-hidden">
            <div class="p-10">
                <h2 class="text-2xl font-extrabold text-slate-900 mb-2">Đăng nhập</h2>
                <p class="text-slate-500 mb-8 font-medium">Vui lòng nhập thông tin quản trị viên để tiếp tục.</p>

                @if(session('error'))
                    <div class="bg-red-50 border border-red-100 text-red-600 px-4 py-3 rounded-xl mb-6 flex items-center text-sm font-bold">
                        <i class="fa-solid fa-circle-exclamation mr-2"></i>
                        {{ session('error') }}
                    </div>
                @endif
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-4 py-3 rounded-xl mb-6 flex items-center text-sm font-bold">
                        <i class="fa-solid fa-circle-check mr-2"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Email Quản trị</label>
                        <div class="relative group">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <input type="email" name="email" id="email" class="w-full pl-12 pr-4 py-3.5 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-medium text-slate-900" placeholder="admin@modernshop.com" required autofocus>
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-bold text-slate-700 mb-2">Mật khẩu</label>
                        <div class="relative group">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-blue-600 transition-colors">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" name="password" id="password" class="w-full pl-12 pr-4 py-3.5 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 outline-none transition-all font-medium text-slate-900" placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-4 bg-slate-900 hover:bg-slate-800 text-white font-black rounded-2xl transition-all shadow-lg shadow-slate-900/20 active:scale-[0.98] flex items-center justify-center uppercase tracking-widest text-sm">
                            Đăng nhập hệ thống <i class="fa-solid fa-arrow-right ml-2"></i>
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="bg-slate-50 px-10 py-6 border-t border-slate-100 text-center">
                <a href="{{ route('trangchu') }}" class="text-sm font-bold text-slate-500 hover:text-blue-600 transition-colors inline-flex items-center">
                    <i class="fa-solid fa-house-chimney mr-2"></i> Quay lại trang chủ
                </a>
            </div>
        </div>

        <p class="text-center mt-10 text-slate-400 text-xs font-bold uppercase tracking-widest">
            &copy; {{ date('Y') }} ModernShop Administrative Suite
        </p>
    </div>

</body>
</html>
