<x-layout-admin>
    <x-slot:title>Điểm danh Thủ công</x-slot:title>

    <div class="max-w-5xl mx-auto">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-3">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-clipboard-check text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Điểm danh Thủ công</h1>
                    <p class="text-gray-500 dark:text-slate-400 text-sm mt-1">
                        Nhập mã sinh viên để tra cứu và điểm danh trực tiếp
                    </p>
                </div>
            </div>
        </div>

        <!-- Main Card -->
        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <!-- Step 1: Tra cứu sinh viên -->
            <div class="p-8 border-b border-gray-200 dark:border-slate-700">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                        <span class="text-blue-600 dark:text-blue-400 font-bold text-sm">1</span>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Tra cứu thông tin sinh viên</h3>
                </div>

                <form action="{{ route('admin.attendance.create') }}" method="GET">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-2 group">
                            <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                Mã số sinh viên <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 w-11 h-11 bg-blue-50 dark:bg-blue-900/30 rounded-xl flex items-center justify-center group-focus-within:bg-blue-100 dark:group-focus-within:bg-blue-900/50 transition-colors">
                                    <i class="fa-solid fa-id-card text-blue-600 dark:text-blue-400 text-lg"></i>
                                </div>
                                <input type="text" name="student_code" required value="{{ request('student_code') }}"
                                    placeholder="Nhập MSSV, ví dụ: 2123110308"
                                    class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-blue-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-blue-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                            </div>
                        </div>
                        <div class="flex items-end">
                            <button type="submit"
                                class="w-full h-14 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-[1.02] flex items-center justify-center gap-2">
                                <i class="fas fa-search"></i>
                                <span>Tra cứu</span>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Helper Text -->
                <div class="mt-4 flex items-center gap-2 text-sm text-gray-500 dark:text-slate-400">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>Nhập chính xác mã số sinh viên để tìm kiếm thông tin</span>
                </div>
            </div>

            @isset($student)
                <!-- Student Info Display -->
                <div
                    class="p-8 bg-gradient-to-br from-blue-50 to-indigo-50 dark:from-blue-900/10 dark:to-indigo-900/10 border-b-2 border-blue-200 dark:border-blue-800">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-check-circle text-blue-600 dark:text-blue-400"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Thông tin đã tìm thấy</h3>
                    </div>

                    <!-- Student Card -->
                    <div
                        class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border-2 border-blue-200 dark:border-blue-800 p-6">
                        <div class="flex items-start gap-5">
                            <!-- Avatar -->
                            <div
                                class="w-20 h-20 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg flex-shrink-0">
                                <i class="fa-solid fa-user-graduate text-white text-3xl"></i>
                            </div>

                            <!-- Info -->
                            <div class="flex-1">
                                <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">{{ $student->full_name }}
                                </h4>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                    <!-- MSSV -->
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                                            <i class="fa-solid fa-id-card text-blue-600 dark:text-blue-400"></i>
                                        </div>
                                        <div>
                                            <div class="text-xs text-gray-500 dark:text-slate-400">Mã số SV</div>
                                            <div class="font-semibold text-gray-900 dark:text-white">
                                                {{ $student->student_code }}</div>
                                        </div>
                                    </div>

                                    <!-- Class -->
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                                            <i class="fa-solid fa-users text-purple-600 dark:text-purple-400"></i>
                                        </div>
                                        <div>
                                            <div class="text-xs text-gray-500 dark:text-slate-400">Lớp</div>
                                            <div class="font-semibold text-gray-900 dark:text-white">{{ $student->class }}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Points -->
                                    <div class="flex items-center gap-2">
                                        <div
                                            class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                                            <i class="fa-solid fa-star text-green-600 dark:text-green-400"></i>
                                        </div>
                                        <div>
                                            <div class="text-xs text-gray-500 dark:text-slate-400">Điểm hiện tại</div>
                                            <div class="font-bold text-2xl text-green-600 dark:text-green-400">
                                                {{ number_format($student->activity_point, 1)  }} </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Chọn hoạt động & Xác nhận -->
                <div class="p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div
                            class="w-8 h-8 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center">
                            <span class="text-indigo-600 dark:text-indigo-400 font-bold text-sm">2</span>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Chọn hoạt động và xác nhận</h3>
                    </div>

                    <form action="{{ route('admin.attendance.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <input type="hidden" name="student_code" value="{{ $student->student_code }}">
                        <input type="hidden" name="location" value="Thêm thủ công">

                        <!-- Activity Selection -->
                        <div class="group">
                            <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                Hoạt động <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 w-11 h-11 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center group-focus-within:bg-indigo-100 dark:group-focus-within:bg-indigo-900/50 transition-colors z-10">
                                    <i class="fa-solid fa-calendar-days text-indigo-600 dark:text-indigo-400"></i>
                                </div>
                                <select name="activity_id" required
                                    class="w-full h-14 pl-16 pr-12 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white appearance-none cursor-pointer">
                                    <option value="">-- Vui lòng chọn hoạt động --</option>
                                    @foreach ($activities as $row)
                                        <option value="{{ $row->id }}" @selected(old('activity_id') == $row->id)>
                                            {{ $row->activity_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <i
                                    class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                            </div>
                            @error('activity_id')
                                <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        @error('student_code')
                            <div class="bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 p-4 rounded-r-lg">
                                <div class="flex gap-3">
                                    <i class="fa-solid fa-exclamation-triangle text-red-600 dark:text-red-400 mt-0.5"></i>
                                    <p class="text-sm text-red-800 dark:text-red-300">{{ $message }}</p>
                                </div>
                            </div>
                        @enderror

                        <!-- Action Buttons -->
                        <div
                            class="flex flex-col sm:flex-row justify-end gap-4 pt-6 border-t border-gray-200 dark:border-slate-700">
                            <a href="{{ route('admin.attendance.index') }}"
                                class="order-2 sm:order-1 px-6 py-3 bg-white dark:bg-slate-700 hover:bg-gray-50 dark:hover:bg-slate-600 text-gray-700 dark:text-white text-sm font-semibold rounded-xl border-2 border-gray-300 dark:border-slate-600 transition-all shadow-sm hover:shadow text-center">
                                <i class="fas fa-times mr-2"></i> Hủy bỏ
                            </a>
                            <button type="submit"
                                class="order-1 sm:order-2 group relative px-8 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white text-sm font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center justify-center gap-2">
                                <div class="w-6 h-6 bg-white/20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <span>Xác nhận điểm danh</span>
                                <div
                                    class="absolute -inset-1 bg-gradient-to-r from-green-600 to-emerald-600 rounded-xl blur opacity-30 group-hover:opacity-50 transition-opacity -z-10">
                                </div>
                            </button>
                        </div>

                        <!-- Info Box -->
                        <div class="bg-amber-50 dark:bg-amber-900/20 border-l-4 border-amber-500 p-4 rounded-r-lg">
                            <div class="flex gap-3">
                                <i class="fa-solid fa-lightbulb text-amber-600 dark:text-amber-400 mt-0.5"></i>
                                <div class="text-sm text-amber-800 dark:text-amber-300">
                                    <p class="font-semibold mb-1">Lưu ý:</p>
                                    <p>Điểm danh thủ công sẽ được ghi nhận ngay lập tức. Vui lòng kiểm tra kỹ thông tin sinh
                                        viên và hoạt động trước khi xác nhận.</p>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            @else
                <!-- Empty State -->
                <div class="p-16 text-center">
                    <div
                        class="w-24 h-24 bg-gray-100 dark:bg-slate-700 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-search text-4xl text-gray-400 dark:text-slate-500"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-white mb-2">Chưa có thông tin</h3>
                    <p class="text-gray-500 dark:text-slate-400 max-w-md mx-auto">
                        Nhập mã số sinh viên ở trên và nhấn "Tra cứu" để hiển thị thông tin và thực hiện điểm danh
                    </p>
                </div>
            @endisset
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-file text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-lg mb-2">Phương thức khác</h4>
                        <p class="text-sm text-green-100 mb-3">Tải lên danh sách điểm danh nhanh hơn và chính xác hơn
                        </p>
                        <a href="{{ route('admin.attendance.import') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg text-sm font-semibold transition-all">
                            <i class="fa-solid fa-file"></i>
                            <span>Chuyển sang tải lên danh sách</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-qrcode text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-lg mb-2">Phương thức khác</h4>
                        <p class="text-sm text-green-100 mb-3">Sử dụng quét QR Code để điểm danh nhanh hơn và chính xác
                            hơn</p>
                        <a href="{{ route('admin.attendance.add') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg text-sm font-semibold transition-all">
                            <i class="fa-solid fa-camera"></i>
                            <span>Chuyển sang quét QR</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout-admin>
