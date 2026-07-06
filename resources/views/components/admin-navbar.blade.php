<aside id="sidebar"
    class="bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 w-72
                  absolute inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0
                  transition-transform duration-300 ease-in-out shadow-2xl z-50 flex flex-col border-r border-gray-200 dark:border-slate-700">

    <div class="flex items-center justify-between px-6 py-6 border-b border-gray-200 dark:border-slate-700">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
            <div
                class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg transform group-hover:scale-110 transition-transform">
                <i class="fas fa-code text-white text-lg"></i>
            </div>
            <div>
                <div class="text-lg font-bold text-gray-900 dark:text-white">Admin Panel</div>
                <div class="text-xs text-gray-500 dark:text-slate-400">{{$setting->title ?? ""}}</div>
            </div>
        </a>
        <button id="sidebar-close"
            class="md:hidden w-8 h-8 rounded-lg bg-gray-100 dark:bg-slate-700 hover:bg-gray-200 dark:hover:bg-slate-600 flex items-center justify-center transition-colors">
            <i class="fa-solid fa-xmark text-gray-600 dark:text-gray-300"></i>
        </button>
    </div>

    <nav class="flex-1 px-4 py-2 space-y-1 overflow-y-auto custom-scrollbar">

        <a href="{{ route('admin.dashboard') }}"
            class="nav-link flex items-center gap-3 py-3 px-4 rounded-xl font-semibold transition-all
                      hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50 dark:hover:from-indigo-900/20 dark:hover:to-purple-900/20
                      @if (request()->routeIs('admin.dashboard')) active bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-lg shadow-indigo-500/30 @endif">
            <div
                class="w-9 h-9 rounded-lg flex items-center justify-center
                        @if (request()->routeIs('admin.dashboard')) bg-white/20 @else bg-indigo-100 dark:bg-indigo-900/30 @endif">
                <i
                    class="fas fa-home @if (request()->routeIs('admin.dashboard')) text-white @else text-indigo-600 dark:text-indigo-400 @endif"></i>
            </div>
            <span>Trang chủ</span>
        </a>

        <div class="py-2">
            <div class="h-px bg-gradient-to-r from-transparent via-gray-300 dark:via-slate-600 to-transparent">
            </div>
        </div>


        @php
            $manageActive = Str::contains(request()->path(), [
                'admin/student',
                'admin/activity',
                'admin/contact',
                'admin/attendance',
                'admin/notification',
            ]);
        @endphp
        <div class="relative">
            <button type="button"
                class="sidebar-dropdown-toggle nav-link flex items-center justify-between w-full py-3 px-4 rounded-xl
                               font-semibold transition-all
                               hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50 dark:hover:from-indigo-900/20 dark:hover:to-purple-900/20
                               @if ($manageActive) active bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 text-indigo-600 dark:text-indigo-400 @endif">
                <span class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-lg flex items-center justify-center bg-indigo-100 dark:bg-indigo-900/30">
                        <i class="fas fa-database text-indigo-600 dark:text-indigo-400"></i>
                    </div>
                    <span>Quản lý dữ liệu</span>
                </span>
                <i class="fas fa-chevron-down text-xs transition-transform duration-300"></i>
            </button>
            <ul class="submenu mt-1 space-y-1">
                <li><a href="{{ route('admin.student.index') }}"
                        class="flex items-center gap-3 py-2.5 pl-14 pr-4 rounded-lg text-sm transition-all
                                       hover:bg-slate-100 dark:hover:bg-slate-700/50
                                       @if (Str::contains(request()->path(), 'admin/student')) text-indigo-600 dark:text-indigo-400 font-semibold bg-slate-100 dark:bg-slate-700/50 @endif">
                        <i class="fa-solid fa-user-graduate w-4 text-center"></i>
                        <span>Sinh viên</span>
                    </a></li>

                <li><a href="{{ route('admin.activity.index') }}"
                        class="flex items-center gap-3 py-2.5 pl-14 pr-4 rounded-lg text-sm transition-all
                                       hover:bg-slate-100 dark:hover:bg-slate-700/50
                                       @if (Str::contains(request()->path(), 'admin/activity')) text-indigo-600 dark:text-indigo-400 font-semibold bg-slate-100 dark:bg-slate-700/50 @endif">
                        <i class="fa-solid fa-calendar-days w-4 text-center"></i>
                        <span>Hoạt động</span>
                    </a></li>

                <li><a href="{{ route('admin.attendance.index') }}"
                        class="flex items-center gap-3 py-2.5 pl-14 pr-4 rounded-lg text-sm transition-all
                                       hover:bg-slate-100 dark:hover:bg-slate-700/50
                                       @if (Str::contains(request()->path(), 'admin/attendance')) text-indigo-600 dark:text-indigo-400 font-semibold bg-slate-100 dark:bg-slate-700/50 @endif">
                        <i class="fa-solid fa-clipboard-check w-4 text-center"></i>
                        <span>Điểm danh</span>
                    </a></li>



                <li><a href="{{ route('admin.notification.index') }}"
                        class="flex items-center gap-3 py-2.5 pl-14 pr-4 rounded-lg text-sm transition-all
                                       hover:bg-slate-100 dark:hover:bg-slate-700/50
                                       @if (Str::contains(request()->path(), 'admin/notification')) text-indigo-600 dark:text-indigo-400 font-semibold bg-slate-100 dark:bg-slate-700/50 @endif">
                        <i class="fa-solid fa-bell w-4 text-center"></i>
                        <span>Thông báo</span>
                    </a></li>


                <li><a href="{{ route('admin.contact.index') }}"
                        class="flex items-center gap-3 py-2.5 pl-14 pr-4 rounded-lg text-sm transition-all
                                       hover:bg-slate-100 dark:hover:bg-slate-700/50
                                       @if (Str::contains(request()->path(), 'admin/contact')) text-indigo-600 dark:text-indigo-400 font-semibold bg-slate-100 dark:bg-slate-700/50 @endif">
                        <i class="fa-solid fa-envelope w-4 text-center"></i>
                        <span>Liên hệ</span>
                    </a></li>

            </ul>
        </div>

        @php
            $toolActive = Str::contains(request()->path(), [
                'admin/tools',
                'admin/menu',
                'admin/pioneerDue',
                'admin/social',
                'admin/socialIcon',
                'admin/setting',
                'admin/role',
                'admin/user',
            ]);
        @endphp
        <div class="relative">
            <button type="button"
                class="sidebar-dropdown-toggle nav-link flex items-center justify-between w-full py-3 px-4 rounded-xl
                               font-semibold transition-all
                               hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50 dark:hover:from-indigo-900/20 dark:hover:to-purple-900/20
                               @if ($toolActive) active bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 text-indigo-600 dark:text-indigo-400 @endif">
                <span class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg flex items-center justify-center bg-amber-100 dark:bg-amber-900/30">
                        <i class="fas fa-wrench text-amber-600 dark:text-amber-400"></i>
                    </div>
                    <span>Công cụ</span>
                </span>
                <i class="fas fa-chevron-down text-xs transition-transform duration-300"></i>
            </button>
            <ul class="submenu mt-1 space-y-1">
                <li><a href="{{ route('admin.tools.index') }}"
                        class="flex items-center gap-3 py-2.5 pl-14 pr-4 rounded-lg text-sm transition-all
                                       hover:bg-slate-100 dark:hover:bg-slate-700/50
                                       @if (Str::contains(request()->path(), 'admin/tools')) text-indigo-600 dark:text-indigo-400 font-semibold bg-slate-100 dark:bg-slate-700/50 @endif">
                        <i class="fa-solid fa-screwdriver-wrench w-4 text-center"></i>
                        <span>Công cụ</span>
                    </a></li>
                <li><a href="{{ route('admin.menu.index') }}"
                        class="flex items-center gap-3 py-2.5 pl-14 pr-4 rounded-lg text-sm transition-all
                                       hover:bg-slate-100 dark:hover:bg-slate-700/50
                                       @if (Str::contains(request()->path(), 'admin/menu')) text-indigo-600 dark:text-indigo-400 font-semibold bg-slate-100 dark:bg-slate-700/50 @endif">
                        <i class="fa-solid fa-bars w-4 text-center"></i>
                        <span>Menu</span>
                    </a></li>

                <li><a href="{{ route('admin.pioneerDue.index') }}"
                        class="flex items-center gap-3 py-2.5 pl-14 pr-4 rounded-lg text-sm transition-all
                                       hover:bg-slate-100 dark:hover:bg-slate-700/50
                                       @if (Str::contains(request()->path(), 'admin/pioneerDue')) text-indigo-600 dark:text-indigo-400 font-semibold bg-slate-100 dark:bg-slate-700/50 @endif">
                        <i class="fa-solid fa-icons w-4 text-center"></i>
                        <span>Đoàn phí</span>
                    </a></li>
                <li><a href="{{ route('admin.social.index') }}"
                        class="flex items-center gap-3 py-2.5 pl-14 pr-4 rounded-lg text-sm transition-all
                                       hover:bg-slate-100 dark:hover:bg-slate-700/50
                                       @if (Str::contains(request()->path(), 'admin/social')) text-indigo-600 dark:text-indigo-400 font-semibold bg-slate-100 dark:bg-slate-700/50 @endif">
                        <i class="fa-solid fa-share-nodes w-4 text-center"></i>
                        <span>Socials</span>
                    </a></li>
                <li><a href="{{ route('admin.socialIcon.index') }}"
                        class="flex items-center gap-3 py-2.5 pl-14 pr-4 rounded-lg text-sm transition-all
                                       hover:bg-slate-100 dark:hover:bg-slate-700/50
                                       @if (Str::contains(request()->path(), 'admin/socialIcon')) text-indigo-600 dark:text-indigo-400 font-semibold bg-slate-100 dark:bg-slate-700/50 @endif">
                        <i class="fa-solid fa-icons w-4 text-center"></i>
                        <span>Social Icons</span>
                    </a></li>

                <li><a href="{{ route('admin.setting.index') }}"
                        class="flex items-center gap-3 py-2.5 pl-14 pr-4 rounded-lg text-sm transition-all
                                       hover:bg-slate-100 dark:hover:bg-slate-700/50
                                       @if (Str::contains(request()->path(), 'admin/setting')) text-indigo-600 dark:text-indigo-400 font-semibold bg-slate-100 dark:bg-slate-700/50 @endif">
                        <i class="fa-solid fa-cog w-4 text-center"></i>
                        <span>Cấu hình</span>
                    </a></li>

                <li><a href="{{ route('admin.role.index') }}"
                        class="flex items-center gap-3 py-2.5 pl-14 pr-4 rounded-lg text-sm transition-all
                                       hover:bg-slate-100 dark:hover:bg-slate-700/50
                                       @if (Str::contains(request()->path(), 'admin/role')) text-indigo-600 dark:text-indigo-400 font-semibold bg-slate-100 dark:bg-slate-700/50 @endif">
                        <i class="fa-solid fa-user-tie w-4 text-center"></i>
                        <span>Chức vụ</span>
                    </a></li>

                <li><a href="{{ route('admin.user.index') }}"
                        class="flex items-center gap-3 py-2.5 pl-14 pr-4 rounded-lg text-sm transition-all
                                       hover:bg-slate-100 dark:hover:bg-slate-700/50
                                       @if (Str::contains(request()->path(), 'admin/user')) text-indigo-600 dark:text-indigo-400 font-semibold bg-slate-100 dark:bg-slate-700/50 @endif">
                        <i class="fa-solid fa-users w-4 text-center"></i>
                        <span>Người dùng</span>
                    </a></li>
            </ul>
        </div>
    </nav>



    <div class="px-4 py-4 border-t border-gray-200 dark:border-slate-700">
        <div
            class="flex items-center gap-3 p-3 rounded-xl bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20">
            <div
                class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center shadow-lg">
                <i class="fa-solid fa-code text-white"></i>
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-xs font-semibold text-gray-900 dark:text-white truncate">Admin Panel</div>
                <div class="text-xs text-gray-500 dark:text-slate-400">Version 1.0.0</div>
                <div class="text-xs text-gray-500 dark:text-slate-400">Create by: XienDev</div>
            </div>
        </div>
    </div>
</aside>
