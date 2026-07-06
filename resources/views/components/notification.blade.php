<section id="notifications" class="py-16 md:py-24 bg-slate-50 dark:bg-slate-900/50">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <h2 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight mb-2">Thông báo mới</h2>
                <p class="text-slate-500 text-lg">Cập nhật tin tức nóng hổi từ văn phòng Đoàn</p>
            </div>
            <div class="hidden md:block h-1 w-32 bg-blue-600 rounded-full mb-2"></div>
        </div>

        @if (count($notifications) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                {{-- Tin nổi bật nhất (Bên trái) --}}
                <div class="lg:col-span-7">
                    <a href="{{ route('notification.detail', $notifications[0]->id) }}" 
                       class="group relative block h-full bg-white dark:bg-slate-900 rounded-[2rem] overflow-hidden shadow-lg hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-300 border border-slate-100 dark:border-slate-800">
                        <div class="absolute top-6 right-6 z-10">
                            <span class="px-3 py-1 bg-rose-500 text-white text-xs font-black rounded-lg shadow-lg shadow-rose-500/30">MỚI NHẤT</span>
                        </div>
                        
                        <div class="p-8 md:p-10 flex flex-col h-full justify-between">
                            <div>
                                <div class="mb-4 text-slate-400 font-medium text-sm flex items-center gap-2">
                                    <i class="far fa-clock"></i>
                                    {{ $notifications[0]->created_at->diffForHumans() }}
                                </div>
                                <h3 class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white mb-4 group-hover:text-blue-600 transition-colors line-clamp-3">
                                    {{ $notifications[0]->title }}
                                </h3>
                                <p class="text-slate-600 dark:text-slate-400 text-base leading-relaxed line-clamp-3">
                                    {{ Str::limit(strip_tags($notifications[0]->content), 250) }}
                                </p>
                            </div>
                            
                            <div class="mt-8 pt-8 border-t border-slate-100 dark:border-slate-800 flex items-center text-blue-600 font-bold group-hover:translate-x-2 transition-transform">
                                Xem chi tiết <i class="fas fa-arrow-right ml-2"></i>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- Danh sách tin cũ hơn (Bên phải) --}}
                <div class="lg:col-span-5 flex flex-col gap-4">
                    @foreach ($notifications as $item)
                        @if ($loop->first) @continue @endif
                        <a href="{{ route('notification.detail', $item->id) }}" 
                           class="group p-5 bg-white dark:bg-slate-900 rounded-2xl shadow-sm hover:shadow-md border border-slate-100 dark:border-slate-800 flex items-start gap-4 transition-all">
                            <div class="shrink-0 h-12 w-12 bg-blue-50 dark:bg-blue-900/30 text-blue-600 rounded-xl flex items-center justify-center font-bold">
                                {{ $loop->iteration }}
                            </div>
                            <div class="min-w-0">
                                <h4 class="font-bold text-slate-900 dark:text-white line-clamp-2 group-hover:text-blue-600 transition-colors">
                                    {{ $item->title }}
                                </h4>
                                <div class="mt-2 flex items-center gap-3 text-xs text-slate-500 font-medium">
                                    <span><i class="far fa-calendar-alt mr-1"></i> {{ $item->created_at->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @else
            <div class="text-center py-16 bg-white dark:bg-slate-900 rounded-[2rem] border-2 border-dashed border-slate-200 dark:border-slate-800">
                <div class="inline-flex h-16 w-16 bg-slate-100 dark:bg-slate-800 rounded-full items-center justify-center mb-4">
                    <i class="fas fa-inbox text-2xl text-slate-400"></i>
                </div>
                <p class="text-slate-500 font-medium">Hiện tại chưa có thông báo mới!</p>
            </div>
        @endif
    </div>
</section>