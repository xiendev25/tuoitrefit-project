<footer class="bg-white dark:bg-slate-950 border-t border-slate-200 dark:border-slate-800 pt-16 pb-8 relative overflow-hidden">
    {{-- Họa tiết nền --}}
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 via-indigo-500 to-blue-500"></div>
    <div class="absolute -top-24 -left-24 w-64 h-64 bg-blue-500/5 rounded-full blur-3xl pointer-events-none"></div>
    
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
            {{-- Cột 1: Thông tin chung --}}
            <div class="lg:col-span-2">
                <a href="{{ route('index') }}" class="inline-flex items-center gap-2 mb-6 group">
                    <div class="w-10 h-10 bg-blue-600 text-white rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/30 group-hover:rotate-12 transition-transform">
                        <i class="fas fa-code text-lg"></i>
                    </div>
                    <div>
                        <span class="block text-xl font-black text-slate-900 dark:text-white uppercase tracking-tight leading-none">
                            {{ $setting->title ?? 'Tuổi Trẻ FIT' }}
                        </span>
                        <span class="text-xs font-bold text-blue-600 tracking-widest">SYSTEM V2.0</span>
                    </div>
                </a>
                <p class="text-slate-500 dark:text-slate-400 mb-6 leading-relaxed max-w-md">
                    Hệ thống quản lý hoạt động và điểm rèn luyện dành cho sinh viên Khoa Công Nghệ Thông Tin. <br>
                    Kết nối - Sáng tạo - Tiên phong chuyển đổi số.
                </p>
                <div class="flex gap-3">
                    @foreach ($socials as $item)
                            <a href="{{$item->social_icon->link}}{{$item->username}}" class="w-10 h-10 rounded-full bg-white/10 hover:bg-white text-white hover:text-blue-600 flex items-center justify-center transition-all">
                                <i class="{{$item->social_icon->icon}}"></i>
                            </a>
                            @endforeach
                </div>
            </div>

            {{-- Cột 2: Liên kết nhanh --}}
            <div>
                <h4 class="font-black text-slate-900 dark:text-white mb-6 uppercase text-sm tracking-wider">Liên kết</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('index') }}" class="text-slate-500 hover:text-blue-600 transition-colors">Trang chủ</a></li>
                    <li><a href="{{ route('find') }}" class="text-slate-500 hover:text-blue-600 transition-colors">Tra cứu</a></li>
                    <li><a href="{{ route('attendance') }}" class="text-slate-500 hover:text-blue-600 transition-colors">Điểm danh</a></li>
                    <li><a href="{{ route('index') }}#notifications" class="text-slate-500 hover:text-blue-600 transition-colors">Thông báo</a></li>
                </ul>
            </div>

            {{-- Cột 3: Liên hệ --}}
            <div>
                <h4 class="font-black text-slate-900 dark:text-white mb-6 uppercase text-sm tracking-wider">Liên hệ</h4>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3 text-slate-500">
                        <i class="fas fa-map-marker-alt mt-1 text-blue-500"></i>
                        <span class="text-sm">20 Tăng Nhơn Phú, Phước Long B, TP. Thủ Đức, TP.HCM</span>
                    </li>
                    <li class="flex items-center gap-3 text-slate-500">
                        <i class="fas fa-envelope text-blue-500"></i>
                        <span class="text-sm">{{$setting->email}}</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-slate-100 dark:border-slate-800 pt-8 text-center sm:text-left flex flex-col sm:flex-row justify-between items-center gap-4">
            <p class="text-slate-400 text-sm">
                &copy; {{ date('Y') }} <strong>Khoa CNTT - Trường Cao đẳng Công Thương TP. HCM</strong>. All rights reserved.
            </p>
            <p class="text-slate-400 text-xs font-medium flex items-center gap-1">
                Designed with <i class="fas fa-heart text-rose-500 animate-pulse"></i> by <a href="https://xien.io.vn" class="text-blue-600 hover:underline" target="_blank">Lê Trần Chính Nguyên</a>
            </p>
        </div>
    </div>
</footer>

<a href="https://xien.io.vn" target="_blank" 
   class="fixed bottom-6 right-6 z-40 group animate-bounce-slow" aria-label="Contact Developer">
   <div class="flex items-center justify-center w-12 h-12 bg-slate-900 text-blue-400 rounded-full shadow-xl shadow-slate-900/30 border border-slate-700 group-hover:scale-110 transition-transform">
       <i class="fas fa-code"></i>
   </div>
</a>