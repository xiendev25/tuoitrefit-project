<x-layout-app>
    <x-slot:title>{{ $notification->title }}</x-slot:title>

    {{-- CSS RIÊNG ĐỂ HIỂN THỊ NỘI DUNG TINYMCE --}}
    <x-slot:head>
        <style>
            /* Khôi phục danh sách không thứ tự (ul) */
            .html-content ul {
                list-style-type: disc !important;
                padding-left: 1.5rem !important;
                margin-bottom: 1rem !important;
            }
            /* Khôi phục danh sách có thứ tự (ol) */
            .html-content ol {
                list-style-type: decimal !important;
                padding-left: 1.5rem !important;
                margin-bottom: 1rem !important;
            }
            /* Style cho các dòng danh sách */
            .html-content li {
                margin-bottom: 0.5rem;
                line-height: 1.6;
            }
            /* Danh sách lồng nhau */
            .html-content ul ul, .html-content ol ul {
                list-style-type: circle !important;
                margin-top: 0.5rem;
            }
            /* Khôi phục thẻ Link (a) */
            .html-content a {
                color: #2563eb; /* blue-600 */
                text-decoration: underline;
                font-weight: 600;
                transition: color 0.2s;
            }
            .html-content a:hover {
                color: #1d4ed8; /* blue-700 */
            }
            .dark .html-content a {
                color: #60a5fa; /* blue-400 */
            }
            /* Khôi phục các thẻ tiêu đề (h1-h6) nếu có trong bài viết */
            .html-content h1, .html-content h2, .html-content h3, .html-content h4 {
                font-weight: 800;
                margin-top: 1.5rem;
                margin-bottom: 0.75rem;
                line-height: 1.3;
            }
            .html-content h1 { font-size: 1.875rem; } /* 30px */
            .html-content h2 { font-size: 1.5rem; }   /* 24px */
            .html-content h3 { font-size: 1.25rem; }  /* 20px */
            
            /* Đảm bảo ảnh responsive */
            .html-content img {
                max-width: 100%;
                height: auto;
                border-radius: 0.75rem;
                margin: 1rem auto;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            }
            
            /* Đoạn văn bản */
            .html-content p {
                margin-bottom: 1rem;
                line-height: 1.7;
            }
            
            /* Bảng biểu */
            .html-content table {
                width: 100%;
                border-collapse: collapse;
                margin: 1rem 0;
            }
            .html-content td, .html-content th {
                border: 1px solid #cbd5e1;
                padding: 0.5rem;
            }
            .dark .html-content td, .dark .html-content th {
                border-color: #334155;
            }
        </style>
    </x-slot:head>

    <section class="py-12 md:py-24 bg-white dark:bg-slate-950 min-h-screen">
        <div class="container mx-auto px-4 max-w-4xl">
            {{-- Nút Quay lại --}}
            <a href="{{ route('index') }}#notifications" 
               class="group inline-flex items-center gap-2 text-slate-500 hover:text-blue-600 font-bold mb-8 transition-colors">
                <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center group-hover:bg-blue-100 dark:group-hover:bg-blue-900/30 transition-colors">
                    <i class="fas fa-arrow-left text-sm"></i>
                </div>
                Quay lại danh sách
            </a>

            <article>
                {{-- Header Thông báo --}}
                <header class="mb-10 pb-10 border-b border-slate-100 dark:border-slate-800">
                    <div class="flex items-center gap-3 text-sm text-slate-500 mb-4">
                        <span class="bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 px-3 py-1 rounded-full font-bold text-xs uppercase tracking-wide">
                            Thông báo
                        </span>
                        <span>&bull;</span>
                        <span class="flex items-center gap-1">
                            <i class="far fa-clock"></i> 
                            {{ $notification->created_at->format('d/m/Y H:i') }}
                        </span>
                    </div>
                    
                    <h1 class="text-3xl md:text-4xl lg:text-5xl font-black text-slate-900 dark:text-white leading-tight mb-6">
                        {{ $notification->title }}
                    </h1>
                    
                    {{-- Social Share nhỏ (Optional) --}}
                    <div class="flex items-center gap-4">
                        <span class="text-xs font-bold text-slate-400 uppercase">Chia sẻ:</span>
                        <div class="flex gap-2">
                            <button class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center hover:bg-blue-700 transition"><i class="fab fa-facebook-f text-xs"></i></button>
                            <button class="w-8 h-8 rounded-full bg-sky-500 text-white flex items-center justify-center hover:bg-sky-600 transition"><i class="fab fa-twitter text-xs"></i></button>
                            <button class="w-8 h-8 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center hover:bg-slate-300 transition" onclick="navigator.clipboard.writeText(window.location.href); alert('Đã sao chép liên kết!');"><i class="fas fa-link text-xs"></i></button>
                        </div>
                    </div>
                </header>

                {{-- NỘI DUNG CHÍNH --}}
                {{-- Class "html-content" sẽ áp dụng các style CSS đã viết ở trên --}}
                <div class="html-content text-slate-700 dark:text-slate-300 text-lg">
                    {!! $notification->content !!}
                </div>

                {{-- Link đính kèm (Nếu có) --}}
                @if($notification->link)
                    <div class="mt-12 p-6 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-slate-200 dark:border-slate-800 flex flex-col md:flex-row items-center justify-between gap-4 hover:border-blue-300 dark:hover:border-blue-700 transition-colors shadow-sm">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-blue-100 dark:bg-blue-900/30 text-blue-600 rounded-2xl flex items-center justify-center text-2xl shrink-0">
                                <i class="fas fa-link"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 dark:text-white text-lg">Liên kết đính kèm</h4>
                                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Nhấp để truy cập nội dung gốc hoặc tài liệu</p>
                            </div>
                        </div>
                        <a href="{{ $notification->link }}" target="_blank" 
                           class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-600/20 transition-all hover:-translate-y-1">
                            <span>Truy cập ngay</span>
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                @endif
            </article>
        </div>
    </section>
</x-layout-app>