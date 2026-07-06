@props(['type' => 'info', 'title', 'message'])

@php
    // Cấu hình màu sắc cho Light/Dark mode
    $colors = [
        'success' => [
            'border' => 'border-emerald-500',
            'icon_bg' => 'bg-emerald-100 dark:bg-emerald-500/20',
            'icon_text' => 'text-emerald-600 dark:text-emerald-400',
            'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />'
        ],
        'error' => [
            'border' => 'border-rose-500',
            'icon_bg' => 'bg-rose-100 dark:bg-rose-500/20',
            'icon_text' => 'text-rose-600 dark:text-rose-400',
            'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />'
        ],
        'warning' => [
            'border' => 'border-amber-500',
            'icon_bg' => 'bg-amber-100 dark:bg-amber-500/20',
            'icon_text' => 'text-amber-600 dark:text-amber-400',
            'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />'
        ],
        'info' => [
            'border' => 'border-blue-500',
            'icon_bg' => 'bg-blue-100 dark:bg-blue-500/20',
            'icon_text' => 'text-blue-600 dark:text-blue-400',
            'icon_svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />'
        ]
    ];

    $style = $colors[$type] ?? $colors['info'];
@endphp

<div {{ $attributes->merge(['class' => 'js-alert fixed top-24 right-4 z-[9999] w-full max-w-sm transform transition-all duration-500 ease-out translate-x-0 opacity-100']) }}
     role="alert">
    <div class="relative bg-white dark:bg-slate-900 rounded-2xl shadow-2xl shadow-slate-200/50 dark:shadow-black/50 overflow-hidden border border-slate-100 dark:border-slate-800 pl-4">
        
        {{-- Thanh màu chỉ báo bên trái --}}
        <div class="absolute top-0 bottom-0 left-0 w-1.5 {{ $style['border'] }} bg-current"></div>

        <div class="p-5 flex items-start gap-4">
            {{-- Icon --}}
            <div class="shrink-0">
                <div class="w-10 h-10 rounded-full {{ $style['icon_bg'] }} {{ $style['icon_text'] }} flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        {!! $style['icon_svg'] !!}
                    </svg>
                </div>
            </div>

            {{-- Nội dung --}}
            <div class="flex-1 pt-0.5">
                <h3 class="font-black text-slate-800 dark:text-white text-base mb-1">
                    {{ $title }}
                </h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                    {{ $message }}
                </p>
            </div>

            {{-- Nút tắt --}}
            <button type="button" class="js-alert-dismiss shrink-0 -mr-2 -mt-2 p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const alerts = document.querySelectorAll('.js-alert');
        alerts.forEach(el => {
            const dismissBtn = el.querySelector('.js-alert-dismiss');
            const close = () => {
                el.classList.add('translate-x-full', 'opacity-0');
                setTimeout(() => el.remove(), 500);
            };

            // Tự động tắt sau 5s
            setTimeout(close, 5000);

            if(dismissBtn) dismissBtn.addEventListener('click', close);
        });
    });
</script>