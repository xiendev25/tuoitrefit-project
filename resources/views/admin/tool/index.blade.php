<x-layout-admin>
    <x-slot:title>Công cụ</x-slot:title>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-6 sm:mb-8">
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl sm:rounded-2xl flex items-center justify-center shadow-lg flex-shrink-0">
                    <i class="fa-solid fa-screwdriver-wrench text-white text-xl sm:text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">Công cụ Quản trị</h1>
                    <p class="text-gray-500 dark:text-slate-400 text-xs sm:text-sm mt-1">
                        Export dữ liệu, backup, restore và các công cụ hỗ trợ khác
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-4 sm:space-y-6">

            {{-- KHỐI EXPORT --}}
            <div class="bg-white dark:bg-slate-800 rounded-xl sm:rounded-2xl shadow-xl sm:shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                <div class="p-4 sm:p-6 md:p-8 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50">
                    <div class="flex items-center gap-2 sm:gap-3">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-file-export text-indigo-600 dark:text-indigo-400 text-base sm:text-xl"></i>
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-lg sm:text-xl font-bold text-gray-900 dark:text-white">Xuất dữ liệu Excel</h2>
                            <p class="text-xs sm:text-sm text-gray-500 dark:text-slate-400">Export dữ liệu ra file Excel với bộ lọc tùy chọn</p>
                        </div>
                    </div>
                </div>

                <div class="p-4 sm:p-6 md:p-8 space-y-6 sm:space-y-8">

                    {{-- EXPORT SINH VIÊN --}}
                    <div class="border-l-4 border-indigo-500 pl-4 sm:pl-6 space-y-3 sm:space-y-4">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-user-graduate text-indigo-600 dark:text-indigo-400 text-sm sm:text-base"></i>
                            <span>Xuất danh sách Sinh viên</span>
                        </h3>
                        <form action="{{ route('admin.tools.export.students') }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2 sm:gap-3 md:gap-4">
                                <!-- Filters -->
                                <div class="group">
                                    <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400">
                                        <i class="fa-solid fa-graduation-cap mr-1"></i> Khóa
                                    </label>
                                    <select name="khoa" class="w-full h-10 sm:h-11 px-2 sm:px-3 pr-8 sm:pr-10 rounded-lg bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white text-xs sm:text-sm appearance-none cursor-pointer">
                                        <option value="">Tất cả khóa</option>
                                        @foreach ($khoas as $k)
                                            <option value="{{ $k }}">Khóa {{ $k }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="group">
                                    <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400">
                                        <i class="fa-solid fa-users mr-1"></i> Lớp
                                    </label>
                                    <input type="text" name="class" placeholder="CCQ2311I" class="w-full h-10 sm:h-11 px-2 sm:px-3 rounded-lg bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white text-xs sm:text-sm placeholder:text-gray-400">
                                </div>
                                <div class="group col-span-2 sm:col-span-1">
                                    <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400">
                                        <i class="fa-solid fa-magnifying-glass mr-1"></i> Tìm
                                    </label>
                                    <input type="text" name="search" placeholder="MSSV, tên" class="w-full h-10 sm:h-11 px-2 sm:px-3 rounded-lg bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white text-xs sm:text-sm placeholder:text-gray-400">
                                </div>
                                <div class="group">
                                    <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400">
                                        <i class="fa-solid fa-calendar mr-1"></i> Năm
                                    </label>
                                    <input type="number" name="school_year" value="{{ old('school_year', $school_year ?? null) }}" placeholder="2025" class="w-full h-10 sm:h-11 px-2 sm:px-3 rounded-lg bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white text-xs sm:text-sm placeholder:text-gray-400">
                                </div>
                                <div class="group">
                                    <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400">
                                        <i class="fa-solid fa-list-ol mr-1"></i> HK
                                    </label>
                                    <select name="semester" class="w-full h-10 sm:h-11 px-2 sm:px-3 pr-8 sm:pr-10 rounded-lg bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white text-xs sm:text-sm appearance-none cursor-pointer">
                                        <option value="">Tất cả</option>
                                        <option value="1" {{ (isset($semester) && $semester == 1) ? 'selected' : '' }}>HK 1</option>
                                        <option value="2" {{ (isset($semester) && $semester == 2) ? 'selected' : '' }}>HK 2</option>
                                    </select>
                                </div>
                                <div class="flex items-end col-span-2 sm:col-span-3 lg:col-span-1">
                                    <button type="submit" class="w-full h-10 sm:h-11 px-3 sm:px-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-lg font-semibold text-xs sm:text-sm shadow-lg hover:shadow-xl transition-all transform hover:scale-105 active:scale-95 flex items-center justify-center gap-1.5 sm:gap-2">
                                        <i class="fa-solid fa-file-excel text-sm"></i>
                                        <span>Xuất</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    {{-- EXPORT HOẠT ĐỘNG --}}
                    <div class="border-l-4 border-blue-500 pl-4 sm:pl-6 space-y-3 sm:space-y-4">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-calendar-days text-blue-600 dark:text-blue-400 text-sm sm:text-base"></i>
                            <span>Xuất danh sách Hoạt động</span>
                        </h3>
                        <form action="{{ route('admin.tools.export.activities') }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2 sm:gap-3 md:gap-4">
                                <div class="group">
                                    <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400">
                                        <i class="fa-solid fa-toggle-on mr-1"></i> Trạng thái
                                    </label>
                                    <select name="status" class="w-full h-10 sm:h-11 px-2 sm:px-3 pr-8 sm:pr-10 rounded-lg bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-gray-900 dark:text-white text-xs sm:text-sm appearance-none cursor-pointer">
                                        <option value="">Tất cả</option>
                                        <option value="1">✓ Hoạt động</option>
                                        <option value="0">✕ Tạm ẩn</option>
                                    </select>
                                </div>
                                <div class="group col-span-2 sm:col-span-1">
                                    <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400">
                                        <i class="fa-solid fa-magnifying-glass mr-1"></i> Tìm
                                    </label>
                                    <input type="text" name="search" placeholder="Tên hoặc mô tả" class="w-full h-10 sm:h-11 px-2 sm:px-3 rounded-lg bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-gray-900 dark:text-white text-xs sm:text-sm placeholder:text-gray-400">
                                </div>
                                <div class="group">
                                    <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400">
                                        <i class="fa-solid fa-calendar mr-1"></i> Năm
                                    </label>
                                    <input type="number" name="school_year" value="{{ old('school_year', $school_year ?? null) }}" placeholder="2025" class="w-full h-10 sm:h-11 px-2 sm:px-3 rounded-lg bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-gray-900 dark:text-white text-xs sm:text-sm placeholder:text-gray-400">
                                </div>
                                <div class="group">
                                    <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400">
                                        <i class="fa-solid fa-list-ol mr-1"></i> HK
                                    </label>
                                    <select name="semester" class="w-full h-10 sm:h-11 px-2 sm:px-3 pr-8 sm:pr-10 rounded-lg bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-gray-900 dark:text-white text-xs sm:text-sm appearance-none cursor-pointer">
                                        <option value="">Tất cả</option>
                                        <option value="1" {{ (isset($semester) && $semester == 1) ? 'selected' : '' }}>HK 1</option>
                                        <option value="2" {{ (isset($semester) && $semester == 2) ? 'selected' : '' }}>HK 2</option>
                                    </select>
                                </div>
                                <div class="flex items-end col-span-2 sm:col-span-3 lg:col-span-1">
                                    <button type="submit" class="w-full h-10 sm:h-11 px-3 sm:px-4 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white rounded-lg font-semibold text-xs sm:text-sm shadow-lg hover:shadow-xl transition-all transform hover:scale-105 active:scale-95 flex items-center justify-center gap-1.5 sm:gap-2">
                                        <i class="fa-solid fa-file-excel text-sm"></i>
                                        <span>Xuất</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    {{-- EXPORT ĐIỂM DANH --}}
                    <div class="border-l-4 border-green-500 pl-4 sm:pl-6 space-y-3 sm:space-y-4">
                        <h3 class="text-base sm:text-lg font-semibold text-gray-800 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-clipboard-check text-green-600 dark:text-green-400 text-sm sm:text-base"></i>
                            <span>Xuất dữ liệu Điểm danh</span>
                        </h3>
                        <form action="{{ route('admin.tools.export.attendances') }}" method="POST">
                            @csrf
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-2 sm:gap-3 md:gap-4">
                                <div class="group">
                                    <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400">
                                        <i class="fa-solid fa-graduation-cap mr-1"></i> Khóa
                                    </label>
                                    <select name="khoa" class="w-full h-10 sm:h-11 px-2 sm:px-3 pr-8 sm:pr-10 rounded-lg bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-green-500 focus:ring-4 focus:ring-green-500/10 transition-all text-gray-900 dark:text-white text-xs sm:text-sm appearance-none cursor-pointer">
                                        <option value="">Tất cả</option>
                                        @foreach ($khoas as $k)
                                            <option value="{{ $k }}">Khóa {{ $k }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="group">
                                    <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400">
                                        <i class="fa-solid fa-users mr-1"></i> Lớp
                                    </label>
                                    <input type="text" name="class" placeholder="CCQ2311I" class="w-full h-10 sm:h-11 px-2 sm:px-3 rounded-lg bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-green-500 focus:ring-4 focus:ring-green-500/10 transition-all text-gray-900 dark:text-white text-xs sm:text-sm placeholder:text-gray-400">
                                </div>
                                <div class="group col-span-2 sm:col-span-1">
                                    <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400">
                                        <i class="fa-solid fa-magnifying-glass mr-1"></i> Tìm
                                    </label>
                                    <input type="text" name="search" placeholder="MSSV" class="w-full h-10 sm:h-11 px-2 sm:px-3 rounded-lg bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-green-500 focus:ring-4 focus:ring-green-500/10 transition-all text-gray-900 dark:text-white text-xs sm:text-sm placeholder:text-gray-400">
                                </div>
                                <div class="group">
                                    <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400">
                                        <i class="fa-solid fa-calendar mr-1"></i> Năm
                                    </label>
                                    <input type="number" name="school_year" value="{{ old('school_year', $school_year ?? null) }}" placeholder="2025" class="w-full h-10 sm:h-11 px-2 sm:px-3 rounded-lg bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-green-500 focus:ring-4 focus:ring-green-500/10 transition-all text-gray-900 dark:text-white text-xs sm:text-sm placeholder:text-gray-400">
                                </div>
                                <div class="group">
                                    <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400">
                                        <i class="fa-solid fa-list-ol mr-1"></i> HK
                                    </label>
                                    <select name="semester" class="w-full h-10 sm:h-11 px-2 sm:px-3 pr-8 sm:pr-10 rounded-lg bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-green-500 focus:ring-4 focus:ring-green-500/10 transition-all text-gray-900 dark:text-white text-xs sm:text-sm appearance-none cursor-pointer">
                                        <option value="">Tất cả</option>
                                        <option value="1">HK 1</option>
                                        <option value="2">HK 2</option>
                                    </select>
                                </div>
                                <div class="group col-span-2 lg:col-span-1">
                                    <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400 truncate">
                                        <i class="fa-solid fa-bullseye mr-1"></i> Hoạt động
                                    </label>
                                    <select name="activity_id" class="w-full h-10 sm:h-11 px-2 sm:px-3 pr-8 sm:pr-10 rounded-lg bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-green-500 focus:ring-4 focus:ring-green-500/10 transition-all text-gray-900 dark:text-white text-xs sm:text-sm appearance-none cursor-pointer">
                                        <option value="">Tất cả</option>
                                        @foreach ($activities as $a)
                                            <option value="{{ $a->id }}">{{ Str::limit($a->activity_name, 20) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex items-end col-span-2 sm:col-span-3 lg:col-span-1">
                                    <button type="submit" class="w-full h-10 sm:h-11 px-3 sm:px-4 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white rounded-lg font-semibold text-xs sm:text-sm shadow-lg hover:shadow-xl transition-all transform hover:scale-105 active:scale-95 flex items-center justify-center gap-1.5 sm:gap-2">
                                        <i class="fa-solid fa-file-excel text-sm"></i>
                                        <span>Xuất</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- KHỐI BACKUP & TOOLS --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">

                {{-- BACKUP & RESTORE --}}
                <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-xl sm:rounded-2xl shadow-xl sm:shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50">
                        <div class="flex items-center gap-2 sm:gap-3">
                            <div class="w-9 h-9 sm:w-10 sm:h-10 bg-green-100 dark:bg-green-900/30 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-database text-green-600 dark:text-green-400 text-sm sm:text-base"></i>
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white">Backup & Restore</h2>
                                <p class="text-xs sm:text-sm text-gray-500 dark:text-slate-400">Sao lưu và khôi phục dữ liệu JSON</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 sm:p-6 space-y-4 sm:space-y-6">
                        {{-- BACKUP --}}
                        <form action="{{ route('admin.tools.backup') }}" method="POST" class="space-y-3 sm:space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs sm:text-sm font-bold text-gray-700 dark:text-slate-300 mb-2 sm:mb-3">
                                    <i class="fa-solid fa-check-double mr-1"></i> Chọn bảng cần backup:
                                </label>
                                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-1.5 sm:gap-2">
                                    @php
                                        $tableList = [
                                            ['value' => 'students', 'label' => 'SV', 'icon' => 'user-graduate'],
                                            ['value' => 'activities', 'label' => 'HĐ', 'icon' => 'calendar'],
                                            ['value' => 'attendances', 'label' => 'ĐD', 'icon' => 'check'],
                                            ['value' => 'pioneer_dues', 'label' => 'ĐP', 'icon' => 'money-bill'],
                                            ['value' => 'roles', 'label' => 'CV', 'icon' => 'user-tie'],
                                            ['value' => 'student_roles', 'label' => 'SV-CV', 'icon' => 'users-gear'],
                                            ['value' => 'notifications', 'label' => 'TB', 'icon' => 'bell'],
                                            ['value' => 'contacts', 'label' => 'LH', 'icon' => 'envelope'],
                                        ];
                                    @endphp
                                    @foreach ($tableList as $table)
                                        <label class="flex items-center gap-1.5 sm:gap-2 px-2 sm:px-3 py-1.5 sm:py-2 rounded-lg border-2 border-gray-200 dark:border-slate-600 hover:border-green-500 dark:hover:border-green-500 cursor-pointer transition-all bg-gray-50 dark:bg-slate-700/30">
                                            <input type="checkbox" name="tables[]" value="{{ $table['value'] }}" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-green-600 bg-gray-100 border-gray-300 rounded focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 flex-shrink-0">
                                            <span class="flex-1 text-xs sm:text-sm font-medium text-gray-700 dark:text-slate-300 truncate">
                                                {{ $table['label'] }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            <button type="submit" class="w-full sm:w-auto px-4 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white rounded-lg sm:rounded-xl font-semibold text-xs sm:text-sm shadow-lg hover:shadow-xl transition-all transform hover:scale-105 active:scale-95 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-download text-sm"></i>
                                <span>Tải backup</span>
                            </button>
                        </form>

                        <div class="border-t border-gray-200 dark:border-slate-700 pt-4 sm:pt-6"></div>

                        {{-- RESTORE --}}
                        <form action="{{ route('admin.tools.restore') }}" method="POST" enctype="multipart/form-data" class="space-y-3 sm:space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs sm:text-sm font-bold text-gray-700 dark:text-slate-300 mb-2 sm:mb-3">
                                    <i class="fa-solid fa-upload mr-1"></i> Khôi phục từ file JSON:
                                </label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400">
                                            <i class="fa-solid fa-file-code mr-1"></i> File JSON
                                        </label>
                                        <input type="file" name="file" accept="application/json,.json,text/plain" required class="block w-full text-xs sm:text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 p-2 sm:p-2.5">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold mb-1.5 sm:mb-2 text-gray-600 dark:text-slate-400">
                                            <i class="fa-solid fa-cog mr-1"></i> Chế độ
                                        </label>
                                        <select name="mode" class="w-full h-10 sm:h-11 px-2 sm:px-3 pr-8 sm:pr-10 rounded-lg bg-gray-50 dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-rose-500 focus:ring-4 focus:ring-rose-500/10 transition-all text-gray-900 dark:text-white text-xs sm:text-sm appearance-none cursor-pointer">
                                            <option value="append">Append (chèn thêm)</option>
                                            <option value="replace">Replace (xoá & chèn)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" onclick="return confirm('⚠️ CẢNH BÁO: Khôi phục dữ liệu?\n\nNếu chọn \'Replace\', toàn bộ dữ liệu trong các bảng tương ứng sẽ BỊ XÓA SẠCH trước khi chèn dữ liệu mới.\n\nHành động này KHÔNG THỂ HOÀN TÁC!');" class="w-full sm:w-auto px-4 sm:px-6 py-2.5 sm:py-3 bg-gradient-to-r from-rose-600 to-red-600 hover:from-rose-700 hover:to-red-700 text-white rounded-lg sm:rounded-xl font-semibold text-xs sm:text-sm shadow-lg hover:shadow-xl transition-all transform hover:scale-105 active:scale-95 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-rotate text-sm"></i>
                                <span>Khôi phục</span>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- THÙNG RÁC + ĐỒNG BỘ --}}
                <div class="space-y-4 sm:space-y-6">

                    {{-- THÙNG RÁC --}}
                    <div class="bg-white dark:bg-slate-800 rounded-xl sm:rounded-2xl shadow-xl sm:shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                        <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-red-50 to-rose-50 dark:from-red-900/10 dark:to-rose-900/10">
                            <div class="flex items-center gap-2 sm:gap-3">
                                <div class="w-9 h-9 sm:w-10 sm:h-10 bg-red-100 dark:bg-red-900/30 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-trash text-red-600 dark:text-red-400 text-sm sm:text-base"></i>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white">Thùng rác</h3>
                                    <p class="text-xs text-gray-500 dark:text-slate-400">Xóa vĩnh viễn</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 sm:p-6">
                            <form action="{{ route('admin.tools.trash.empty') }}" method="POST" onsubmit="return confirm('⚠️ CẢNH BÁO: Xóa vĩnh viễn các bản ghi đã chọn?\n\nHành động này KHÔNG THỂ HOÀN TÁC!');">
                                @csrf
                                @method('DELETE')
                                <div class="space-y-2 mb-3 sm:mb-4 max-h-64 overflow-y-auto">
                                    @php
                                        $trashList = [
                                            ['value' => 'students', 'label' => 'Sinh viên'],
                                            ['value' => 'activities', 'label' => 'Hoạt động'],
                                            ['value' => 'attendances', 'label' => 'Điểm danh'],
                                            ['value' => 'pioneer_dues', 'label' => 'Đoàn phí'],
                                            ['value' => 'roles', 'label' => 'Chức vụ'],
                                            ['value' => 'notifications', 'label' => 'Thông báo'],
                                        ];
                                    @endphp
                                    @foreach ($trashList as $item)
                                        <label class="flex items-center gap-2 px-2 sm:px-3 py-1.5 sm:py-2 rounded-lg border-2 border-gray-200 dark:border-slate-600 hover:border-red-500 dark:hover:border-red-500 cursor-pointer transition-all bg-gray-50 dark:bg-slate-700/30">
                                            <input type="checkbox" name="modules[]" value="{{ $item['value'] }}" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-red-600 bg-gray-100 border-gray-300 rounded focus:ring-red-500 dark:bg-gray-700 dark:border-gray-600 flex-shrink-0">
                                            <span class="flex-1 text-xs sm:text-sm font-medium text-gray-700 dark:text-slate-300">
                                                {{ $item['label'] }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                <button type="submit" class="w-full px-3 sm:px-4 py-2.5 sm:py-3 bg-gradient-to-r from-red-600 to-rose-600 hover:from-red-700 hover:to-rose-700 text-white rounded-lg sm:rounded-xl font-semibold text-xs sm:text-sm shadow-lg hover:shadow-xl transition-all transform hover:scale-105 active:scale-95 flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-fire text-sm"></i>
                                    <span>Xóa vĩnh viễn</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- ĐỒNG BỘ LLCT --}}
                    <div class="bg-white dark:bg-slate-800 rounded-xl sm:rounded-2xl shadow-xl sm:shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                        <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/10 dark:to-indigo-900/10">
                            <div class="flex items-center gap-2 sm:gap-3">
                                <div class="w-9 h-9 sm:w-10 sm:h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-rotate text-blue-600 dark:text-blue-400 text-sm sm:text-base"></i>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-base sm:text-lg font-bold text-gray-900 dark:text-white">Đồng bộ</h3>
                                    <p class="text-xs text-gray-500 dark:text-slate-400">Cập nhật dữ liệu</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 sm:p-6">
                            <form action="{{ route('admin.tools.syncLLCT') }}" method="POST" onsubmit="return confirm('Đồng bộ dữ liệu LLCT ngay bây giờ?');">
                                @csrf
                                <div class="mb-3 sm:mb-4 p-2.5 sm:p-3 bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 rounded-r-lg">
                                    <p class="text-xs text-blue-800 dark:text-blue-300">
                                        <i class="fa-solid fa-info-circle mr-1"></i>
                                        Đồng bộ thông tin LLCT từ hệ thống
                                    </p>
                                </div>
                                <button type="submit" class="w-full px-3 sm:px-4 py-2.5 sm:py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-lg sm:rounded-xl font-semibold text-xs sm:text-sm shadow-lg hover:shadow-xl transition-all transform hover:scale-105 active:scale-95 flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-arrows-rotate text-sm"></i>
                                    <span>Đồng bộ LLCT</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- CÁC THẺ THÔNG TIN NHANH --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6 mt-4 sm:mt-6">

            <div class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl sm:rounded-2xl p-4 sm:p-6 text-white shadow-xl">
                <div class="flex items-start gap-3 sm:gap-4">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/20 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-exclamation-triangle text-xl sm:text-2xl"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="font-bold text-base sm:text-lg mb-2">Cảnh báo</h4>
                        <ul class="space-y-0.5 sm:space-y-1 text-xs sm:text-sm text-amber-100">
                            <li>• Backup thường xuyên</li>
                            <li>• Xóa vĩnh viễn không hoàn tác</li>
                            <li>• Cẩn thận với Replace mode</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl sm:rounded-2xl p-4 sm:p-6 text-white shadow-xl">
                <div class="flex items-start gap-3 sm:gap-4">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/20 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-chart-pie text-xl sm:text-2xl"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="font-bold text-base sm:text-lg mb-2">Thống kê</h4>
                        <div class="space-y-1 sm:space-y-2 text-xs sm:text-sm text-indigo-100">
                            <div class="flex justify-between gap-2">
                                <span>Tổng khóa:</span>
                                <span class="font-bold">{{ count($khoas ?? []) }}</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span>Bảng Backup:</span>
                                <span class="font-bold">8</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span>Bảng Trash:</span>
                                <span class="font-bold">6</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl sm:rounded-2xl p-4 sm:p-6 text-white shadow-xl">
                <div class="flex items-start gap-3 sm:gap-4">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/20 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-lightbulb text-xl sm:text-2xl"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="font-bold text-base sm:text-lg mb-2">Mẹo sử dụng</h4>
                        <ul class="space-y-0.5 sm:space-y-1 text-xs sm:text-sm text-green-100">
                            <li>• Export Excel để phân tích</li>
                            <li>• Backup trước khi restore</li>
                            <li>• Dùng filters thu hẹp phạm vi</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout-admin>