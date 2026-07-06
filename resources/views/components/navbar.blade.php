@php
    use Illuminate\Support\Str;

    // Helper xử lý link menu (Giữ nguyên logic của bạn)
    function menu_url($link) {
        if (!$link) return '#';
        if (Str::startsWith($link, ['http://','https://'])) return $link;
        if (Str::startsWith($link, ['#','/'])) return $link;

        [$routeName, $hash] = array_pad(explode('#', $link, 2), 2, null);
        try { $url = route($routeName); } catch (\Throwable $e) { return '#'; }
        if ($hash) $url .= '#' . $hash;
        return $url;
    }
@endphp

<nav id="navbar" class="fixed top-0 w-full z-50 transition-all duration-300 bg-white/80 dark:bg-slate-950/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between h-20">

            {{-- BRAND LOGO --}}
            <a href="{{ route('index') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-indigo-600 text-white rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20 group-hover:scale-105 transition-transform">
                    <i class="fas fa-laptop-code"></i>
                </div>
                <div class="flex flex-col">
                    <span class="text-lg font-black uppercase tracking-tighter text-slate-800 dark:text-white leading-none">
                        {{ $setting->title ?? 'Tuổi Trẻ FIT' }}
                    </span>
                    <span class="text-[10px] font-bold text-blue-600 tracking-widest uppercase">
                        Technology & Youth
                    </span>
                </div>
            </a>

            {{-- DESKTOP MENU --}}
            <div class="hidden lg:flex items-center gap-1">
                @foreach ($menus as $m)
                    <div class="relative group">
                        <a href="{{ menu_url($m->link) }}" 
                           class="px-4 py-2.5 text-sm font-bold text-slate-600 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-all inline-flex items-center gap-1">
                            {{ $m->title }}
                            @if (count($m->children) > 0)
                                <i class="fas fa-chevron-down text-[10px] opacity-50 group-hover:rotate-180 transition-transform"></i>
                            @endif
                        </a>

                        {{-- Dropdown --}}
                        @if (count($m->children) > 0)
                            <div class="absolute top-full right-0 mt-2 w-56 opacity-0 invisible translate-y-2 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-200 z-50">
                                <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-xl shadow-slate-200/50 dark:shadow-black/50 border border-slate-100 dark:border-slate-800 p-2 overflow-hidden">
                                    @foreach ($m->children as $child)
                                        <a href="{{ menu_url($child->link) }}" class="block px-4 py-3 rounded-xl text-sm font-semibold text-slate-600 dark:text-slate-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:text-blue-600 transition-colors">
                                            {{ $child->title }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach

                {{-- Nút hành động nhanh --}}
                <div class="ml-6 pl-6 border-l border-slate-200 dark:border-slate-800 flex items-center gap-3">
                    <a href="{{ route('attendance') }}" class="px-5 py-2.5 bg-slate-900 dark:bg-white text-white dark:text-slate-900 font-black text-sm rounded-xl hover:bg-blue-600 dark:hover:bg-blue-400 dark:hover:text-white transition-colors shadow-lg shadow-slate-900/10">
                        Điểm danh
                    </a>
                    
                    {{-- Nút chuyển Dark/Light (Optional - Nếu bạn muốn thêm sau này) --}}
                    {{-- <button class="w-10 h-10 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors text-slate-500">
                        <i class="fas fa-moon"></i>
                    </button> --}}
                </div>
            </div>

            {{-- MOBILE MENU BUTTON --}}
            <button id="mobile-menu-btn" class="lg:hidden w-10 h-10 flex items-center justify-center text-slate-800 dark:text-white rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                <i class="fas fa-bars text-xl"></i>
            </button>
        </div>
    </div>

    {{-- MOBILE MENU DRAWER --}}
    <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 max-h-[80vh] overflow-y-auto shadow-2xl">
        <div class="p-4 space-y-2">
            @foreach ($menus as $m)
                <div>
                    <div class="flex items-center justify-between">
                        <a href="{{ menu_url($m->link) }}" class="flex-1 py-3 px-4 text-base font-bold text-slate-800 dark:text-slate-200 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800/50">
                            {{ $m->title }}
                        </a>
                        @if (count($m->children) > 0)
                            <button data-submenu-toggle="mob-sub-{{ $m->id }}" class="w-12 h-12 flex items-center justify-center text-slate-400 hover:text-blue-600">
                                <i class="fas fa-chevron-down transition-transform"></i>
                            </button>
                        @endif
                    </div>

                    @if (count($m->children) > 0)
                        <div id="mob-sub-{{ $m->id }}" class="hidden pl-4 pr-2 pb-2 bg-slate-50/50 dark:bg-slate-900/50 rounded-xl mt-1">
                            @foreach ($m->children as $child)
                                <a href="{{ menu_url($child->link) }}" class="block py-3 px-4 text-sm font-semibold text-slate-600 dark:text-slate-400 border-l-2 border-transparent hover:border-blue-500 hover:text-blue-600">
                                    {{ $child->title }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
            
            <div class="pt-4 mt-4 border-t border-slate-200 dark:border-slate-800">
                <a href="{{ route('attendance') }}" class="block w-full py-3 text-center bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30">
                    <i class="fas fa-qrcode mr-2"></i> Điểm danh ngay
                </a>
            </div>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        
        if(btn && menu) {
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
                const icon = btn.querySelector('i');
                if(menu.classList.contains('hidden')) {
                    icon.className = 'fas fa-bars text-xl';
                } else {
                    icon.className = 'fas fa-times text-xl';
                }
            });
        }

        document.querySelectorAll('[data-submenu-toggle]').forEach(toggle => {
            toggle.addEventListener('click', () => {
                const targetId = toggle.getAttribute('data-submenu-toggle');
                const target = document.getElementById(targetId);
                const icon = toggle.querySelector('i');
                
                target.classList.toggle('hidden');
                icon.classList.toggle('rotate-180');
            });
        });
    });
</script>