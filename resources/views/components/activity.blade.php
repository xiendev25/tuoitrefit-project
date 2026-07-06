<section id="activities" class="py-16 md:py-24 relative overflow-hidden">
    {{-- Background decoration --}}
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none z-[-1]">
        <div class="absolute top-[20%] right-0 w-[40rem] h-[40rem] bg-blue-100/50 dark:bg-blue-900/10 rounded-full blur-3xl"></div>
    </div>

    <div class="container mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-black text-slate-900 dark:text-white mb-4">Hoạt động Đoàn - Hội</h2>
            <div class="h-1.5 w-24 bg-gradient-to-r from-blue-600 to-indigo-600 mx-auto rounded-full"></div>
        </div>

        @if ($liveActivities->count() > 0 || $otherActivities->count() > 0)
            
            {{-- ĐANG DIỄN RA --}}
            @if ($liveActivities->count() > 0)
                <div class="mb-12">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="flex h-3 w-3 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                        </span>
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white uppercase tracking-wider">Đang diễn ra</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($liveActivities as $item)
                            <article class="bg-white dark:bg-slate-900 rounded-[2rem] p-6 shadow-xl shadow-blue-500/10 border-2 border-blue-500 relative overflow-hidden group hover:-translate-y-1 transition-transform duration-300">
                                <div class="absolute top-0 right-0 bg-blue-600 text-white text-[10px] font-black px-4 py-2 rounded-bl-2xl uppercase tracking-wider">
                                    Live Action
                                </div>

                                <div class="mb-6 h-14 w-14 bg-blue-100 dark:bg-blue-900/40 text-blue-600 rounded-2xl flex items-center justify-center text-2xl group-hover:rotate-12 transition-transform">
                                    <i class="fas fa-bolt"></i>
                                </div>

                                <h4 class="text-xl font-black text-slate-900 dark:text-white mb-3 line-clamp-2 min-h-[3.5rem]">
                                    {{ $item->activity_name }}
                                </h4>
                                <p class="text-slate-500 text-sm mb-6 line-clamp-2">
                                    {{ $item->description }}
                                </p>

                                <div class="flex items-center justify-between pt-4 border-t border-slate-100 dark:border-slate-800">
                                    <div class="flex items-center gap-2 text-sm font-bold text-blue-600 bg-blue-50 dark:bg-blue-900/30 px-3 py-1.5 rounded-lg">
                                        <i class="fas fa-plus-circle"></i> {{ $item->point }} ĐRL
                                    </div>
                                    <a href="{{ route('attendance') }}" class="text-sm font-bold text-slate-400 hover:text-blue-600 transition-colors">
                                        Điểm danh <i class="fas fa-arrow-right ml-1"></i>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- CÁC HOẠT ĐỘNG KHÁC --}}
            @if ($otherActivities->count() > 0)
                <div>
                    <h3 class="text-xl font-bold text-slate-900 dark:text-white uppercase tracking-wider mb-6">Sắp tới & Khác</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach ($otherActivities as $item)
                            <article class="bg-white dark:bg-slate-900 rounded-3xl p-6 border border-slate-100 dark:border-slate-800 hover:border-blue-400 hover:shadow-lg transition-all duration-300 flex flex-col h-full">
                                <div class="flex items-start justify-between mb-4">
                                    <div class="h-10 w-10 bg-slate-100 dark:bg-slate-800 rounded-xl flex items-center justify-center text-slate-500">
                                        <i class="fas fa-calendar-day"></i>
                                    </div>
                                    <span class="text-xs font-bold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 px-2 py-1 rounded-lg">
                                        +{{ $item->point }} điểm
                                    </span>
                                </div>

                                <h4 class="text-lg font-bold text-slate-900 dark:text-white mb-2 line-clamp-2">
                                    {{ $item->activity_name }}
                                </h4>
                                <p class="text-sm text-slate-500 mb-4 flex-1 line-clamp-3">
                                    {{ $item->description }}
                                </p>
                                
                                <div class="text-xs text-slate-400 font-medium">
                                    <i class="far fa-clock mr-1"></i> {{ $item->created_at->format('d/m/Y') }}
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif

        @else
            <div class="bg-slate-50 dark:bg-slate-900 rounded-[2rem] p-12 text-center border-2 border-dashed border-slate-200 dark:border-slate-800">
                <i class="fas fa-clipboard-list text-5xl text-slate-300 mb-4"></i>
                <p class="text-lg font-bold text-slate-600 dark:text-slate-400">Chưa có hoạt động nào được ghi nhận</p>
                <p class="text-slate-400">Vui lòng quay lại sau nhé!</p>
            </div>
        @endif
    </div>
</section>