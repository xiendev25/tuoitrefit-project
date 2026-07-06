<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('backend/assets/img/apple-icon.png') }}" />
    <link rel="icon" type="image/png" href="{{ asset('backend/assets/img/favicon.png') }}" />
    <title>Đăng Nhập | FIT - HITC Portal</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .animate-slide-in {
            animation: slideInUp 0.6s ease-out;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>

    <script>
        if (localStorage.getItem('dark-mode') === 'true' || (!('dark-mode' in localStorage) && window.matchMedia(
                '(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>

<body
    class="font-sans antialiased bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 dark:from-gray-900 dark:via-slate-900 dark:to-indigo-900 min-h-screen">

    <!-- Background Decorations -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div
            class="absolute -top-40 -right-40 w-80 h-80 bg-purple-300 dark:bg-purple-900 rounded-full mix-blend-multiply dark:mix-blend-soft-light filter blur-3xl opacity-30 animate-float">
        </div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-blue-300 dark:bg-blue-900 rounded-full mix-blend-multiply dark:mix-blend-soft-light filter blur-3xl opacity-30 animate-float"
            style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-indigo-300 dark:bg-indigo-900 rounded-full mix-blend-multiply dark:mix-blend-soft-light filter blur-3xl opacity-20 animate-float"
            style="animation-delay: 4s;"></div>
    </div>

    <main class="relative flex items-center justify-center min-h-screen px-4 py-12">
        <div class="w-full max-w-6xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">

                <!-- Left Side - Branding -->
                <div class="hidden lg:block animate-slide-in">
                    <div class="space-y-8">
                        <!-- Logo & Title -->
                        <div class="space-y-4">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-20 h-20 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center shadow-2xl transform hover:scale-110 transition-transform">
                                    <i class="fa-solid fa-graduation-cap text-white text-4xl"></i>
                                </div>
                                <div>
                                    <h1 class="text-4xl font-bold text-gray-900 dark:text-white">FIT - HITC</h1>
                                    <p class="text-lg text-indigo-600 dark:text-indigo-400 font-semibold">Admin Portal
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Features List -->
                        <div class="space-y-4">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Quản lý toàn diện</h2>
                            <div class="space-y-3">
                                <div
                                    class="flex items-center gap-4 p-4 bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl border border-gray-200 dark:border-slate-700">
                                    <div
                                        class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-users text-blue-600 dark:text-blue-400 text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900 dark:text-white">Quản lý Sinh viên</h3>
                                        <p class="text-sm text-gray-600 dark:text-slate-400">Theo dõi thông tin và hoạt
                                            động</p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center gap-4 p-4 bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl border border-gray-200 dark:border-slate-700">
                                    <div
                                        class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i
                                            class="fa-solid fa-calendar-check text-green-600 dark:text-green-400 text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900 dark:text-white">Điểm danh thông minh
                                        </h3>
                                        <p class="text-sm text-gray-600 dark:text-slate-400">QR Code và thủ công</p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center gap-4 p-4 bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl border border-gray-200 dark:border-slate-700">
                                    <div
                                        class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i
                                            class="fa-solid fa-chart-line text-purple-600 dark:text-purple-400 text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900 dark:text-white">Báo cáo & Thống kê</h3>
                                        <p class="text-sm text-gray-600 dark:text-slate-400">Dữ liệu trực quan và chi
                                            tiết</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div class="grid grid-cols-3 gap-4">
                            <div
                                class="text-center p-4 bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl border border-gray-200 dark:border-slate-700">
                                <div class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">1000+</div>
                                <div class="text-xs text-gray-600 dark:text-slate-400 mt-1">Sinh viên</div>
                            </div>
                            <div
                                class="text-center p-4 bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl border border-gray-200 dark:border-slate-700">
                                <div class="text-3xl font-bold text-green-600 dark:text-green-400">50+</div>
                                <div class="text-xs text-gray-600 dark:text-slate-400 mt-1">Hoạt động</div>
                            </div>
                            <div
                                class="text-center p-4 bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl border border-gray-200 dark:border-slate-700">
                                <div class="text-3xl font-bold text-purple-600 dark:text-purple-400">99%</div>
                                <div class="text-xs text-gray-600 dark:text-slate-400 mt-1">Uptime</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Login Form -->
                <div class="animate-slide-in" style="animation-delay: 0.2s;">
                    <div
                        class="bg-white dark:bg-slate-800 p-8 md:p-10 rounded-3xl shadow-2xl border border-gray-100 dark:border-slate-700 backdrop-blur-sm">

                        <!-- Mobile Logo -->
                        <div class="lg:hidden flex justify-center mb-8">
                            <div
                                class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg">
                                <i class="fa-solid fa-graduation-cap text-white text-3xl"></i>
                            </div>
                        </div>

                        <!-- Header -->
                        <div class="text-center mb-8">
                            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Chào mừng trở lại! 👋</h1>
                            <p class="text-gray-600 dark:text-slate-400">Đăng nhập để tiếp tục quản lý hệ thống</p>
                        </div>

                        <!-- Alerts -->
                        <div class="space-y-3 mb-6">
                            @if (session('success'))
                                <div
                                    class="bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 border-l-4 border-green-500 rounded-r-xl p-4">
                                    <div class="flex items-center gap-3">
                                        <i
                                            class="fa-solid fa-check-circle text-green-600 dark:text-green-400 text-xl"></i>
                                        <div>
                                            <h4 class="text-sm font-bold text-green-800 dark:text-green-300">Thành công!
                                            </h4>
                                            <p class="text-sm text-green-700 dark:text-green-400">
                                                {{ session('success') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (session('error'))
                                <div
                                    class="bg-gradient-to-r from-red-50 to-rose-50 dark:from-red-900/20 dark:to-rose-900/20 border-l-4 border-red-500 rounded-r-xl p-4">
                                    <div class="flex items-center gap-3">
                                        <i
                                            class="fa-solid fa-exclamation-circle text-red-600 dark:text-red-400 text-xl"></i>
                                        <div>
                                            <h4 class="text-sm font-bold text-red-800 dark:text-red-300">Lỗi!</h4>
                                            <p class="text-sm text-red-700 dark:text-red-400">{{ session('error') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Form -->
                        <form role="form" method="POST" action="{{ route('admin.login.auth') }}" class="space-y-6">
                            @csrf

                            <!-- Email -->
                            <div class="group">
                                <label for="email"
                                    class="block mb-2 text-sm font-semibold text-gray-700 dark:text-slate-300">
                                    <i class="fa-solid fa-envelope mr-1 text-indigo-600 dark:text-indigo-400"></i> Email
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-indigo-100 dark:group-focus-within:bg-indigo-900/50 transition-colors">
                                        <i class="fa-solid fa-at text-indigo-600 dark:text-indigo-400"></i>
                                    </div>
                                    <input type="email" name="email" id="email"
                                        class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400"
                                        placeholder="your.email@fit.hitc.edu.vn" required autocomplete="email"
                                        autofocus />
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="group">
                                <label for="password"
                                    class="block mb-2 text-sm font-semibold text-gray-700 dark:text-slate-300">
                                    <i class="fa-solid fa-lock mr-1 text-indigo-600 dark:text-indigo-400"></i> Mật khẩu
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-indigo-100 dark:group-focus-within:bg-indigo-900/50 transition-colors">
                                        <i class="fa-solid fa-key text-indigo-600 dark:text-indigo-400"></i>
                                    </div>
                                    <input type="password" name="password" id="password"
                                        class="w-full h-14 pl-16 pr-12 rounded-xl bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400"
                                        placeholder="••••••••" required autocomplete="current-password" />
                                    <button type="button" onclick="togglePassword()"
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                        <i id="toggleIcon" class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Remember & Forgot -->
                            <div class="flex items-center justify-between">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox"
                                        class="w-4 h-4 text-indigo-600 bg-gray-100 border-gray-300 rounded focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                    <span class="text-sm text-gray-600 dark:text-slate-400">Ghi nhớ đăng nhập</span>
                                </label>
                                <a href="#"
                                    class="text-sm text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300 font-semibold">
                                    Quên mật khẩu?
                                </a>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit"
                                class="group relative w-full h-14 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2">
                                <span>Đăng nhập</span>
                                <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                <div
                                    class="absolute -inset-1 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl blur opacity-30 group-hover:opacity-50 transition-opacity -z-10">
                                </div>
                            </button>
                        </form>

                        <!-- Divider -->
                        <div class="relative my-8">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-200 dark:border-slate-700"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span
                                    class="px-4 bg-white dark:bg-slate-800 text-gray-500 dark:text-slate-400">hoặc</span>
                            </div>
                        </div>

                        <!-- Alternative Login -->
                        <div class="text-center">
                            <p class="text-sm text-gray-600 dark:text-slate-400 mb-4">Đăng nhập bằng</p>
                            <div class="flex gap-3 justify-center">
                                <button
                                    class="w-12 h-12 bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 rounded-xl flex items-center justify-center transition-colors">
                                    <i class="fab fa-google text-gray-700 dark:text-gray-300"></i>
                                </button>
                                <button
                                    class="w-12 h-12 bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 rounded-xl flex items-center justify-center transition-colors">
                                    <i class="fab fa-microsoft text-gray-700 dark:text-gray-300"></i>
                                </button>
                                <button
                                    class="w-12 h-12 bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 rounded-xl flex items-center justify-center transition-colors">
                                    <i class="fab fa-github text-gray-700 dark:text-gray-300"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="mt-8 text-center">
                        <p class="text-sm text-gray-600 dark:text-slate-400">
                            &copy; {{ date('Y') }} FIT - HITC. All rights reserved.
                        </p>
                        <div class="flex items-center justify-center gap-4 mt-3">
                            <a href="/"
                                class="text-xs text-gray-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400">Về
                                trang chủ</a>
                            <span class="text-gray-300 dark:text-slate-600">•</span>
                            <a href="#"
                                class="text-xs text-gray-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400">Trợ
                                giúp</a>
                            <span class="text-gray-300 dark:text-slate-600">•</span>
                            <a href="#"
                                class="text-xs text-gray-500 hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400">Điều
                                khoản</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>

</body>

</html>
