<section id="contact" class="py-16 md:py-24 bg-slate-50 dark:bg-slate-950">
    <div class="container mx-auto px-4">
        <div class="bg-white dark:bg-slate-900 rounded-[3rem] shadow-2xl overflow-hidden flex flex-col lg:flex-row border border-slate-200 dark:border-slate-800">
            
            {{-- Cột Thông tin (Màu xanh) --}}
            <div class="lg:w-2/5 bg-blue-600 p-10 lg:p-14 text-white relative overflow-hidden">
                <div class="relative z-10 h-full flex flex-col justify-between">
                    <div>
                        <h2 class="text-3xl font-black mb-6">Liên hệ với chúng tôi</h2>
                        <p class="text-blue-100 mb-8 leading-relaxed">
                            Mọi thắc mắc về điểm rèn luyện, hoạt động Đoàn - Hội, sinh viên vui lòng để lại lời nhắn. Chúng tôi sẽ phản hồi sớm nhất.
                        </p>
                        
                        <div class="space-y-6">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg">Văn phòng Đoàn</h4>
                                    <p class="text-blue-100 text-sm">20 Tăng Nhơn Phú, TP. Thủ Đức, TP.HCM</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg">Email hỗ trợ</h4>
                                    <p class="text-blue-100 text-sm">{{$setting->email}}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 pt-12 border-t border-white/20">
                        <p class="text-sm font-medium opacity-80">Kết nối mạng xã hội:</p>
                        <div class="flex gap-4 mt-4">
                        @foreach ($socials as $item)
                            <a href="{{$item->social_icon->link}}{{$item->username}}" class="w-10 h-10 rounded-full bg-white/10 hover:bg-white text-white hover:text-blue-600 flex items-center justify-center transition-all">
                                <i class="{{$item->social_icon->icon}}"></i>
                            </a>
                            @endforeach
                        </div>
                        
                    </div>
                </div>

                {{-- Decorative circles --}}
                <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                <div class="absolute top-10 right-10 w-20 h-20 bg-white/5 rounded-full"></div>
            </div>

            {{-- Cột Form (Màu trắng) --}}
            <div class="lg:w-3/5 p-10 lg:p-14">
                <form action="{{ route('contactStore') }}" method="POST" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700 dark:text-slate-300 ml-1">Họ và tên <span class="text-red-500">*</span></label>
                            <input type="text" name="full_name" required 
                                class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 rounded-2xl border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold outline-none"
                                placeholder="Nguyễn Văn A">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-slate-700 dark:text-slate-300 ml-1">Số điện thoại</label>
                            <input type="tel" name="phone" 
                                class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 rounded-2xl border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold outline-none"
                                placeholder="0987...">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700 dark:text-slate-300 ml-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" required 
                            class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 rounded-2xl border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold outline-none"
                            placeholder="sinhvien@example.com">
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-slate-700 dark:text-slate-300 ml-1">Nội dung tin nhắn <span class="text-red-500">*</span></label>
                        <textarea name="message" rows="4" required 
                            class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-800 rounded-2xl border-none focus:ring-2 focus:ring-blue-500 transition-all font-bold outline-none resize-none"
                            placeholder="Em muốn hỏi về..."></textarea>
                    </div>

                    <button type="submit" 
                        class="w-full py-4 bg-slate-900 dark:bg-blue-600 text-white font-black rounded-2xl hover:bg-slate-800 dark:hover:bg-blue-700 transition-all shadow-xl hover:shadow-2xl transform hover:-translate-y-1">
                        GỬI TIN NHẮN <i class="fas fa-paper-plane ml-2"></i>
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>