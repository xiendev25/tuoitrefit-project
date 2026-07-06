<x-layout-admin>
    <x-slot:title>Dashboard</x-slot:title>

    <div class="max-w-[1800px] mx-auto space-y-8">
        <div
            class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-2xl shadow-2xl">
            <div class="absolute inset-0 bg-black/10"></div>
            <div class="absolute -right-16 -top-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>

            <div class="relative p-8 md:p-12">
                <div class="flex items-center justify-between flex-wrap gap-6">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                            Chào mừng trở lại, {{ Auth::user()->name ?? 'Admin' }}! 👋
                        </h1>
                        <p class="text-indigo-100 text-lg">
                            Đây là tổng quan hệ thống của bạn hôm nay - {{ now()->format('d/m/Y') }}
                        </p>
                    </div>
                    <div class="flex gap-3">
                        <button onclick="window.location.reload()"
                            class="px-5 py-3 bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white rounded-xl font-semibold transition-all flex items-center gap-2">
                            <i class="fa-solid fa-rotate"></i>
                            <span class="hidden sm:inline">Làm mới</span>
                        </button>
                        <a href="{{ route('admin.tools.index') }}"
                            class="px-5 py-3 bg-white hover:bg-gray-100 text-indigo-600 rounded-xl font-semibold transition-all flex items-center gap-2 shadow-lg">
                            <i class="fa-solid fa-wrench"></i>
                            <span class="hidden sm:inline">Công cụ</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">

            <div
                class="group bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-gray-100 dark:border-slate-700 overflow-hidden hover:shadow-2xl transition-all transform hover:scale-105">
                <div class="h-2 bg-gradient-to-r from-indigo-500 to-purple-600"></div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-user-graduate text-white text-2xl"></i>
                        </div>
                    </div>
                    <p class="text-sm font-medium text-gray-500 dark:text-slate-400 mb-1">Tổng Sinh viên</p>
                    <p class="text-4xl font-bold text-gray-900 dark:text-white">{{ number_format($studentCount) }}</p>
                    <div class="mt-4 pt-4 border-t border-gray-100 dark:border-slate-700">
                        <a href="{{ route('admin.student.index') }}"
                            class="text-sm text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 font-semibold flex items-center gap-2">
                            Xem chi tiết
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div
                class="group bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-gray-100 dark:border-slate-700 overflow-hidden hover:shadow-2xl transition-all transform hover:scale-105">
                <div class="h-2 bg-gradient-to-r from-blue-500 to-cyan-600"></div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-14 h-14 bg-gradient-to-br from-blue-500 to-cyan-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-calendar-days text-white text-2xl"></i>
                        </div>
                    </div>
                    <p class="text-sm font-medium text-gray-500 dark:text-slate-400 mb-1">Hoạt động</p>
                    <p class="text-4xl font-bold text-gray-900 dark:text-white">{{ number_format($activityCount) }}</p>
                    <div class="mt-4 pt-4 border-t border-gray-100 dark:border-slate-700">
                        <a href="{{ route('admin.activity.index') }}"
                            class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-700 font-semibold flex items-center gap-2">
                            Xem chi tiết
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div
                class="group bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-gray-100 dark:border-slate-700 overflow-hidden hover:shadow-2xl transition-all transform hover:scale-105">
                <div class="h-2 bg-gradient-to-r from-green-500 to-emerald-600"></div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-clipboard-check text-white text-2xl"></i>
                        </div>
                    </div>
                    <p class="text-sm font-medium text-gray-500 dark:text-slate-400 mb-1">Lượt điểm danh</p>
                    <p class="text-4xl font-bold text-gray-900 dark:text-white">{{ number_format($attendanceCount) }}
                    </p>
                    <div class="mt-4 pt-4 border-t border-gray-100 dark:border-slate-700">
                        <a href="{{ route('admin.attendance.index') }}"
                            class="text-sm text-green-600 dark:text-green-400 hover:text-green-700 font-semibold flex items-center gap-2">
                            Xem chi tiết
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div
                class="group bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-gray-100 dark:border-slate-700 overflow-hidden hover:shadow-2xl transition-all transform hover:scale-105">
                <div class="h-2 bg-gradient-to-r from-rose-500 to-pink-600"></div>
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-14 h-14 bg-gradient-to-br from-rose-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-envelope text-white text-2xl"></i>
                        </div>
                    </div>
                    <p class="text-sm font-medium text-gray-500 dark:text-slate-400 mb-1">Liên hệ</p>
                    <p class="text-4xl font-bold text-gray-900 dark:text-white">{{ number_format($contactCount) }}</p>
                    <div class="mt-4 pt-4 border-t border-gray-100 dark:border-slate-700">
                        <a href="{{ route('admin.contact.index') }}"
                            class="text-sm text-rose-600 dark:text-rose-400 hover:text-rose-700 font-semibold flex items-center gap-2">
                            Xem chi tiết
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
            <div
                class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white flex items-center gap-3">
                    <i class="fa-solid fa-bolt text-amber-500"></i>
                    Thao tác nhanh
                </h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">

                    <a href="{{ route('admin.student.create') }}"
                        class="group flex flex-col items-center gap-3 p-6 rounded-xl bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 hover:from-indigo-100 hover:to-purple-100 dark:hover:from-indigo-900/30 dark:hover:to-purple-900/30 border-2 border-indigo-200 dark:border-indigo-800 transition-all transform hover:scale-105">
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all">
                            <i class="fa-solid fa-user-plus text-white text-xl"></i>
                        </div>
                        <span class="text-sm font-semibold text-center text-gray-700 dark:text-slate-300">Thêm SV</span>
                    </a>

                    <a href="{{ route('admin.activity.create') }}"
                        class="group flex flex-col items-center gap-3 p-6 rounded-xl bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-blue-900/20 dark:to-cyan-900/20 hover:from-blue-100 hover:to-cyan-100 dark:hover:from-blue-900/30 dark:hover:to-cyan-900/30 border-2 border-blue-200 dark:border-blue-800 transition-all transform hover:scale-105">
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-blue-600 to-cyan-600 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all">
                            <i class="fa-solid fa-calendar-plus text-white text-xl"></i>
                        </div>
                        <span class="text-sm font-semibold text-center text-gray-700 dark:text-slate-300">Thêm HĐ</span>
                    </a>

                    <a href="{{ route('admin.attendance.add') }}"
                        class="group flex flex-col items-center gap-3 p-6 rounded-xl bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 hover:from-green-100 hover:to-emerald-100 dark:hover:from-green-900/30 dark:hover:to-emerald-900/30 border-2 border-green-200 dark:border-green-800 transition-all transform hover:scale-105">
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-green-600 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all">
                            <i class="fa-solid fa-qrcode text-white text-xl"></i>
                        </div>
                        <span class="text-sm font-semibold text-center text-gray-700 dark:text-slate-300">Quét QR</span>
                    </a>

                    <a href="{{ route('admin.attendance.create') }}"
                        class="group flex flex-col items-center gap-3 p-6 rounded-xl bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20 hover:from-amber-100 hover:to-orange-100 dark:hover:from-amber-900/30 dark:hover:to-orange-900/30 border-2 border-amber-200 dark:border-amber-800 transition-all transform hover:scale-105">
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-amber-600 to-orange-600 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all">
                            <i class="fa-solid fa-clipboard-check text-white text-xl"></i>
                        </div>
                        <span class="text-sm font-semibold text-center text-gray-700 dark:text-slate-300">Điểm
                            danh</span>
                    </a>

                    <a href="{{ route('admin.tools.index') }}"
                        class="group flex flex-col items-center gap-3 p-6 rounded-xl bg-gradient-to-br from-slate-50 to-gray-50 dark:from-slate-700/50 dark:to-gray-700/50 hover:from-slate-100 hover:to-gray-100 dark:hover:from-slate-700 dark:hover:to-gray-700 border-2 border-slate-200 dark:border-slate-600 transition-all transform hover:scale-105">
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-slate-600 to-gray-600 rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-all">
                            <i class="fa-solid fa-wrench text-white text-xl"></i>
                        </div>
                        <span class="text-sm font-semibold text-center text-gray-700 dark:text-slate-300">Công
                            cụ</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div
                class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                <div
                    class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-blue-50 to-cyan-50 dark:from-blue-900/10 dark:to-cyan-900/10">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-calendar-days text-blue-600 dark:text-blue-400"></i>
                            Hoạt động mới
                        </h3>
                        <a href="{{ route('admin.activity.index') }}"
                            class="text-xs text-blue-600 dark:text-blue-400 hover:text-blue-700 font-semibold">
                            Xem tất cả →
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <ul class="space-y-4">
                        @forelse ($recentActivities as $activity)
                            <li
                                class="flex items-start gap-4 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors">
                                <div
                                    class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-star text-blue-600 dark:text-blue-400"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-gray-900 dark:text-white truncate">
                                        {{ $activity->activity_name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">
                                        <i class="fa-regular fa-clock mr-1"></i>
                                        {{ optional($activity->created_at)->diffForHumans() }}
                                    </p>
                                </div>
                            </li>
                        @empty
                            <li class="text-center py-12">
                                <div
                                    class="w-16 h-16 bg-gray-100 dark:bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i
                                        class="fa-solid fa-calendar-xmark text-2xl text-gray-400 dark:text-slate-500"></i>
                                </div>
                                <p class="text-sm text-gray-500 dark:text-slate-400">Chưa có hoạt động nào</p>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div
                class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                <div
                    class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/10 dark:to-orange-900/10">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-bell text-amber-600 dark:text-amber-400"></i>
                            Thông báo mới
                        </h3>
                        <a href="{{ route('admin.notification.index') }}"
                            class="text-xs text-amber-600 dark:text-amber-400 hover:text-amber-700 font-semibold">
                            Xem tất cả →
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <ul class="space-y-4">
                        @forelse ($recentNotifications as $notification)
                            <li
                                class="flex items-start gap-4 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors">
                                <div
                                    class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-bullhorn text-amber-600 dark:text-amber-400"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-gray-900 dark:text-white truncate">
                                        {{ $notification->title }}</p>
                                    <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">
                                        <i class="fa-regular fa-clock mr-1"></i>
                                        {{ optional($notification->created_at)->diffForHumans() }}
                                    </p>
                                </div>
                            </li>
                        @empty
                            <li class="text-center py-12">
                                <div
                                    class="w-16 h-16 bg-gray-100 dark:bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="fa-solid fa-bell-slash text-2xl text-gray-400 dark:text-slate-500"></i>
                                </div>
                                <p class="text-sm text-gray-500 dark:text-slate-400">Chưa có thông báo nào</p>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div
                class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                <div
                    class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-rose-50 to-pink-50 dark:from-rose-900/10 dark:to-pink-900/10">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-envelope text-rose-600 dark:text-rose-400"></i>
                            Liên hệ mới
                        </h3>
                        <a href="{{ route('admin.contact.index') }}"
                            class="text-xs text-rose-600 dark:text-rose-400 hover:text-rose-700 font-semibold">
                            Xem tất cả →
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <ul class="space-y-4">
                        @forelse ($recentContacts as $contact)
                            <li
                                class="flex items-start gap-4 p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-slate-700/50 transition-colors">
                                <div
                                    class="w-10 h-10 bg-rose-100 dark:bg-rose-900/30 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-user text-rose-600 dark:text-rose-400"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-gray-900 dark:text-white truncate">
                                        {{ $contact->full_name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-slate-400 truncate">
                                        {{ $contact->email }}</p>
                                    <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">
                                        <i class="fa-regular fa-clock mr-1"></i>
                                        {{ optional($contact->created_at)->diffForHumans() }}
                                    </p>
                                </div>
                            </li>
                        @empty
                            <li class="text-center py-12">
                                <div
                                    class="w-16 h-16 bg-gray-100 dark:bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="fa-solid fa-inbox text-2xl text-gray-400 dark:text-slate-500"></i>
                                </div>
                                <p class="text-sm text-gray-500 dark:text-slate-400">Chưa có liên hệ nào</p>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

</x-layout-admin>
