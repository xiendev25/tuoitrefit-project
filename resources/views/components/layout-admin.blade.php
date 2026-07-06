<!DOCTYPE html>
<html lang="vi" class="">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? '' }} | {{ $setting->title ?? 'Admin Dashboard' }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset($setting->favicon ?? '') }}">

    <meta name="description" content="{{ $setting->metaDescription ?? '' }} ">
    <meta name="keywords" content="{{ $setting->metaKeywords ?? '' }}">
    <meta property="og:image" content="{{ asset($setting->metaImage ?? '') }}">
    <meta property="og:title" content=" {{ $setting->title ?? 'Admin Dashboard' }}">
    <meta property="og:description" content="{{ $setting->metaDescription ?? '' }}">

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />
    {{ $header ?? '' }}

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .submenu-open {
            max-height: 1000px;
        }

        select option {
            background-color: white;
            color: #1f2937;
        }

        .dark select option {
            background-color: #1e293b;
            color: #e2e8f0;
        }

        .rotate-180 {
            transform: rotate(180deg);
        }

        .nav-link {
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: linear-gradient(to bottom, #6366f1, #8b5cf6);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .nav-link.active::before {
            transform: scaleY(1);
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-animate {
            animation: slideDown 0.3s ease-out;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 3px;
        }

        .dark .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #475569;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }
    </style>

    <script>
        if (localStorage.getItem('theme') === 'dark' ||
            (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    @php
        use Illuminate\Support\Str;
    @endphp
</head>

<body
    class="bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900 dark:to-slate-800 text-slate-600 dark:text-slate-400">
    <div id="app" class="flex h-screen">

        <x-admin-navbar />


        <div id="sidebar-overlay"
            class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden md:hidden z-40 transition-opacity"></div>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header
                class="flex justify-between items-center  border-b border-gray-200 dark:border-slate-700 px-6 py-4 sticky top-0 z-30 shadow-sm backdrop-blur-sm bg-white/80 dark:bg-slate-800/80">

                <div class="flex items-center gap-4">
                    <button id="sidebar-toggle"
                        class="md:hidden w-10 h-10 rounded-xl bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 flex items-center justify-center transition-colors">
                        <i class="fas fa-bars text-gray-600 dark:text-gray-300"></i>
                    </button>
                </div>

                <div class="flex items-center gap-3">

                    <div class="relative">
                        <button id="user-menu-button"
                            class="flex items-center gap-3 px-4 py-2 rounded-xl bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 transition-colors border-2 border-transparent hover:border-indigo-500/20">
                            <div
                                class="w-8 h-8 rounded-lg bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center shadow-md">
                                <i class="fas fa-user text-white text-sm"></i>
                            </div>
                            <div class="hidden sm:block text-left">
                                <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ @Auth::user()->permit == 'admin' ? "Quản trị" : "Người dùng"  }}</div>
                                <div class="text-xs text-gray-500 dark:text-slate-400">{{ @Auth::user()->name }}</div>
                            </div>
                            <i class="fas fa-chevron-down text-xs text-gray-600 dark:text-gray-300 hidden sm:block"></i>
                        </button>

                        <div id="user-menu"
                            class="hidden absolute right-0 mt-2 w-64 bg-white dark:bg-slate-700 rounded-2xl shadow-2xl py-2 z-50 border border-gray-200 dark:border-slate-600">

                            <div class="px-4 py-3 border-b border-gray-200 dark:border-slate-600">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center shadow-md">
                                        <i class="fas fa-user text-white"></i>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-900 dark:text-white">
                                            {{ @Auth::user()->name }}</div>
                                        <div class="text-xs text-gray-500 dark:text-slate-400">
                                            {{ @Auth::user()->email }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="py-2">
                                <a href="{{ route('admin.dashboard') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 dark:text-slate-200 hover:bg-indigo-50 dark:hover:bg-slate-600 transition-colors">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                                        <i class="fas fa-gauge text-indigo-600 dark:text-indigo-400"></i>
                                    </div>
                                    <span class="font-medium">Dashboard</span>
                                </a>
                                <a href="/"
                                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 dark:text-slate-200 hover:bg-indigo-50 dark:hover:bg-slate-600 transition-colors">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                        <i class="fas fa-home text-blue-600 dark:text-blue-400"></i>
                                    </div>
                                    <span class="font-medium">Trang chủ</span>
                                </a>
                            </div>

                            <div class="border-t border-gray-200 dark:border-slate-600 py-2">
                                <a href="{{ route('admin.logout') }}"
                                    class="flex items-center gap-3 px-4 py-2.5 text-sm text-red-500 dark:text-red-600 ">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-red-100 dark:bg-rêd-600 flex items-center justify-center">
                                        <i class="fas fa-sign-out-alt text-red-500"></i>
                                    </div>
                                    <span>Đăng xuất</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 sm:p-6 custom-scrollbar">
                <!-- Toast alerts (nổi lên trên) -->
<div id="toast-stack"
     class="fixed top-5 right-5 z-[60] w-[92vw] sm:w-full sm:max-w-md space-y-3 pointer-events-none">

    @if (session('success'))
        <div
            class="alert-animate pointer-events-auto bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border-l-4 border-green-500 rounded-xl p-4 shadow-lg backdrop-blur">
            <div class="flex items-start gap-3">
                <div
                    class="w-10 h-10 bg-green-100 dark:bg-green-900/50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-circle-check text-green-600 dark:text-green-400 text-lg"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-sm font-bold text-green-900 dark:text-green-200 mb-1">Thành công!</h4>
                    <p class="text-sm text-green-800 dark:text-green-300">{{ session('success') }}</p>
                </div>
                <button type="button"
                    onclick="this.closest('.alert-animate').remove()"
                    class="text-green-600 dark:text-green-400 hover:text-green-800 dark:hover:text-green-200 transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div
            class="alert-animate pointer-events-auto bg-gradient-to-r from-red-50 to-rose-50 dark:from-red-900/20 dark:to-rose-900/20 border-l-4 border-red-500 rounded-xl p-4 shadow-lg backdrop-blur">
            <div class="flex items-start gap-3">
                <div
                    class="w-10 h-10 bg-red-100 dark:bg-red-900/50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-circle-exclamation text-red-600 dark:text-red-400 text-lg"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-sm font-bold text-red-900 dark:text-red-200 mb-1">Lỗi!</h4>
                    <p class="text-sm text-red-800 dark:text-red-300">{{ session('error') }}</p>
                </div>
                <button type="button"
                    onclick="this.closest('.alert-animate').remove()"
                    class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-200 transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
    @endif

    @if (session('warning'))
        <div
            class="alert-animate pointer-events-auto bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 border-l-4 border-amber-500 rounded-xl p-4 shadow-lg backdrop-blur">
            <div class="flex items-start gap-3">
                <div
                    class="w-10 h-10 bg-amber-100 dark:bg-amber-900/50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-triangle-exclamation text-amber-600 dark:text-amber-400 text-lg"></i>
                </div>
                <div class="flex-1">
                    <h4 class="text-sm font-bold text-amber-900 dark:text-amber-200 mb-1">Cảnh báo!</h4>
                    <p class="text-sm text-amber-800 dark:text-amber-300">{{ session('warning') }}</p>
                </div>
                <button type="button"
                    onclick="this.closest('.alert-animate').remove()"
                    class="text-amber-600 dark:text-amber-400 hover:text-amber-800 dark:hover:text-amber-200 transition-colors">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>
    @endif
</div>


                {{ $slot }}
            </main>
        </div>
    </div>

    {{ $footer ?? '' }}

    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebarClose = document.getElementById('sidebar-close');
            const userMenuButton = document.getElementById('user-menu-button');
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebar-overlay');
            const userMenu = document.getElementById('user-menu');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                sidebarOverlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                sidebarOverlay.classList.add('hidden');
                document.body.style.overflow = '';
            }

            if (sidebarToggle) sidebarToggle.addEventListener('click', openSidebar);
            if (sidebarClose) sidebarClose.addEventListener('click', closeSidebar);
            if (sidebarOverlay) sidebarOverlay.addEventListener('click', closeSidebar);

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeSidebar();
            });

            if (userMenuButton) {
                userMenuButton.addEventListener('click', (e) => {
                    e.stopPropagation();
                    userMenu.classList.toggle('hidden');
                });
            }

            document.addEventListener('click', (e) => {
                if (userMenu && !userMenu.contains(e.target) && !userMenuButton.contains(e.target)) {
                    userMenu.classList.add('hidden');
                }
            });

            document.querySelectorAll('.sidebar-dropdown-toggle').forEach(button => {
                const submenu = button.nextElementSibling;
                const chevron = button.querySelector('i.fa-chevron-down');

                if (button.classList.contains('text-indigo-600') || button.classList.contains('active')) {
                    submenu.classList.add('submenu-open');
                    if (chevron) chevron.classList.add('rotate-180');
                }

                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    submenu.classList.toggle('submenu-open');
                    if (chevron) chevron.classList.toggle('rotate-180');
                });
            });

            setTimeout(() => {
                document.querySelectorAll('.alert-animate').forEach(alert => {
                    alert.style.transition = 'opacity 0.5s ease-out';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                });
            }, 5000);

        });
    </script>
</body>

</html>
