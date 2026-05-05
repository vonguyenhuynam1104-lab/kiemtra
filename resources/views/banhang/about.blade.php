@extends('banhang.layout.master')

@section('content')
<!-- Hero Section -->
<div class="relative bg-brand-primary py-20 lg:py-32 overflow-hidden">
    <div class="absolute inset-0 opacity-20" style="background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png')"></div>
    <div class="absolute top-0 right-0 w-1/2 h-full bg-brand-action/5 -skew-x-12 transform translate-x-1/2"></div>
    
    <div class="container mx-auto px-4 lg:px-8 relative z-10 text-center">
        <span class="inline-block px-4 py-1 border border-brand-action text-brand-action text-xs tracking-widest uppercase rounded-full mb-6">Về chúng tôi</span>
        <h1 class="text-4xl lg:text-6xl font-serif font-bold text-white mb-6">Hành Trình Tạo Nên <br><span class="text-brand-action">Trải Nghiệm Đẳng Cấp</span></h1>
        <p class="text-brand-surface/80 max-w-2xl mx-auto font-light text-lg">Chúng tôi cam kết mang đến những sản phẩm chất lượng nhất, được tuyển chọn kỹ lưỡng từ những thương hiệu uy tín hàng đầu.</p>
    </div>
</div>

<div class="bg-brand-surface py-16 lg:py-24">
    <div class="container mx-auto px-4 lg:px-8">
        
        <!-- History -->
        <div class="mb-24">
            <div class="flex flex-col items-center text-center mb-16">
                <span class="text-brand-action tracking-widest uppercase text-xs font-bold mb-2">Our Story</span>
                <h2 class="text-3xl lg:text-4xl font-serif font-bold text-brand-primary">Lịch Sử Hình Thành</h2>
                <div class="w-16 h-1 bg-brand-action mt-4"></div>
            </div>

            <!-- Simplified Timeline for visual appeal -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-brand-border/30 text-center hover:-translate-y-2 transition-transform duration-300">
                    <div class="text-4xl font-serif font-bold text-brand-action/30 mb-4">2003</div>
                    <h4 class="text-xl font-serif font-bold text-brand-primary mb-3">Khởi Đầu</h4>
                    <p class="text-sm text-brand-text/70">Bắt đầu từ một cửa hàng nhỏ với niềm đam mê mang đến những sản phẩm chất lượng cao nhất.</p>
                </div>
                
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-brand-border/30 text-center hover:-translate-y-2 transition-transform duration-300 md:mt-12">
                    <div class="text-4xl font-serif font-bold text-brand-action/30 mb-4">2015</div>
                    <h4 class="text-xl font-serif font-bold text-brand-primary mb-3">Phát Triển</h4>
                    <p class="text-sm text-brand-text/70">Mở rộng chuỗi cửa hàng, nâng cấp trang thiết bị và đội ngũ nhân sự chuyên nghiệp.</p>
                </div>
                
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-brand-border/30 text-center hover:-translate-y-2 transition-transform duration-300 md:mt-24">
                    <div class="text-4xl font-serif font-bold text-brand-action/30 mb-4">2024</div>
                    <h4 class="text-xl font-serif font-bold text-brand-primary mb-3">Vươn Xa</h4>
                    <p class="text-sm text-brand-text/70">Ứng dụng chuyển đổi số, đẩy mạnh mảng thương mại điện tử phục vụ khách hàng toàn quốc.</p>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="bg-white rounded-3xl p-12 shadow-sm border border-brand-border/30 mb-24 relative overflow-hidden">
            <div class="absolute right-0 bottom-0 text-[15rem] text-brand-surface opacity-50 leading-none -mb-10 -mr-10"><i class="fa-solid fa-bag-shopping"></i></div>
            
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 relative z-10">
                <div class="text-center">
                    <div class="text-4xl lg:text-5xl font-serif font-bold text-brand-action mb-2">19K+</div>
                    <div class="text-xs tracking-widest uppercase font-bold text-brand-text/60">Khách Hàng</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl lg:text-5xl font-serif font-bold text-brand-action mb-2">3.5K</div>
                    <div class="text-xs tracking-widest uppercase font-bold text-brand-text/60">Sản Phẩm</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl lg:text-5xl font-serif font-bold text-brand-action mb-2">258K</div>
                    <div class="text-xs tracking-widest uppercase font-bold text-brand-text/60">Giờ Hỗ Trợ</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl lg:text-5xl font-serif font-bold text-brand-action mb-2">150+</div>
                    <div class="text-xs tracking-widest uppercase font-bold text-brand-text/60">Đối Tác</div>
                </div>
            </div>
        </div>

        <!-- Team -->
        <div>
            <div class="flex flex-col items-center text-center mb-16">
                <span class="text-brand-action tracking-widest uppercase text-xs font-bold mb-2">Our People</span>
                <h2 class="text-3xl lg:text-4xl font-serif font-bold text-brand-primary">Đội Ngũ Chuyên Gia</h2>
                <div class="w-16 h-1 bg-brand-action mt-4"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Member -->
                <div class="bg-white rounded-xl overflow-hidden shadow-sm border border-brand-border/30 group">
                    <div class="aspect-square bg-gray-200 overflow-hidden relative">
                        <!-- Placeholder fallback if images not present -->
                        <div class="absolute inset-0 bg-brand-primary/10 flex items-center justify-center text-brand-primary/20 text-6xl"><i class="fa fa-user"></i></div>
                        <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/80 to-transparent translate-y-full group-hover:translate-y-0 transition-transform flex justify-center gap-4">
                            <a href="#" class="text-white hover:text-brand-action"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="text-white hover:text-brand-action"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="p-6 text-center">
                        <h4 class="font-serif font-bold text-lg text-brand-primary mb-1">Lê Văn C</h4>
                        <p class="text-brand-action text-xs uppercase tracking-widest font-bold">Quản Lý Sản Phẩm</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl overflow-hidden shadow-sm border border-brand-border/30 group">
                    <div class="aspect-square bg-gray-200 overflow-hidden relative">
                        <div class="absolute inset-0 bg-brand-primary/10 flex items-center justify-center text-brand-primary/20 text-6xl"><i class="fa fa-user"></i></div>
                    </div>
                    <div class="p-6 text-center">
                        <h4 class="font-serif font-bold text-lg text-brand-primary mb-1">Phạm Văn D</h4>
                        <p class="text-brand-action text-xs uppercase tracking-widest font-bold">Quản Lý Chất Lượng</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl overflow-hidden shadow-sm border border-brand-border/30 group">
                    <div class="aspect-square bg-gray-200 overflow-hidden relative">
                        <div class="absolute inset-0 bg-brand-primary/10 flex items-center justify-center text-brand-primary/20 text-6xl"><i class="fa fa-user"></i></div>
                    </div>
                    <div class="p-6 text-center">
                        <h4 class="font-serif font-bold text-lg text-brand-primary mb-1">Hoàng Thị E</h4>
                        <p class="text-brand-action text-xs uppercase tracking-widest font-bold">Chăm Sóc Khách Hàng</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl overflow-hidden shadow-sm border border-brand-border/30 group">
                    <div class="aspect-square bg-gray-200 overflow-hidden relative">
                        <div class="absolute inset-0 bg-brand-primary/10 flex items-center justify-center text-brand-primary/20 text-6xl"><i class="fa fa-user"></i></div>
                    </div>
                    <div class="p-6 text-center">
                        <h4 class="font-serif font-bold text-lg text-brand-primary mb-1">Đỗ Văn F</h4>
                        <p class="text-brand-action text-xs uppercase tracking-widest font-bold">Kho Vận & Vận Chuyển</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
