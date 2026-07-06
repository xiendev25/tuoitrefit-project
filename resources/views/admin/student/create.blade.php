<x-layout-admin>
    <x-slot:title>Thêm Sinh viên mới</x-slot:title>

    <div class="max-w-5xl mx-auto">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-3">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-user-plus text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Thêm Sinh viên mới</h1>
                    <p class="text-gray-500 dark:text-slate-400 text-sm mt-1">
                        Điền thông tin chi tiết để thêm sinh viên vào hệ thống
                    </p>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <form action="{{ route('admin.student.store') }}" method="POST">
                @csrf

                <div class="p-8 space-y-8">

                    <!-- Thông tin cơ bản -->
                    <div>
                        <div class="flex items-center gap-2 mb-6">
                            <div class="w-1 h-6 bg-gradient-to-b from-indigo-500 to-purple-600 rounded-full"></div>
                            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Thông tin cơ bản</h2>
                        </div>

                        <div class="space-y-5">
                            <!-- Họ và tên -->
                            <div class="group">
                                <label for="full_name"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Họ và tên <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-indigo-100 dark:group-focus-within:bg-indigo-900/50 transition-colors">
                                        <i class="fa-solid fa-user text-indigo-600 dark:text-indigo-400"></i>
                                    </div>
                                    <input type="text" id="full_name" name="full_name" required
                                        value="{{ old('full_name') }}" placeholder="Nhập họ và tên đầy đủ"
                                        class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                </div>
                                @error('full_name')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <!-- MSSV và Lớp -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="group">
                                    <label for="student_code"
                                        class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                        Mã số sinh viên <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-blue-50 dark:bg-blue-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-blue-100 dark:group-focus-within:bg-blue-900/50 transition-colors">
                                            <i class="fa-solid fa-id-card text-blue-600 dark:text-blue-400"></i>
                                        </div>
                                        <input type="text" id="student_code" name="student_code" required
                                            value="{{ old('student_code') }}" placeholder="VD: 2123110308"
                                            class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-blue-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-blue-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                    </div>
                                    @error('student_code')
                                        <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div class="group">
                                    <label for="class"
                                        class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                        Lớp <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-purple-50 dark:bg-purple-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-purple-100 dark:group-focus-within:bg-purple-900/50 transition-colors">
                                            <i class="fa-solid fa-users text-purple-600 dark:text-purple-400"></i>
                                        </div>
                                        <input type="text" id="class" name="class" required
                                            value="{{ old('class') }}" placeholder="VD: CCQ2311I"
                                            class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-purple-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-purple-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                    </div>
                                    @error('class')
                                        <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chức vụ -->
                    <div>
                        <div class="flex items-center gap-2 mb-6">
                            <div class="w-1 h-6 bg-gradient-to-b from-amber-500 to-orange-600 rounded-full"></div>
                            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Chức vụ & Quyền hạn</h2>
                        </div>

                        <div class="group">
                            <label for="role_id"
                                class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                Chức vụ (tùy chọn)
                            </label>
                            <div class="relative">
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-amber-50 dark:bg-amber-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-amber-100 dark:group-focus-within:bg-amber-900/50 transition-colors">
                                    <i class="fa-solid fa-user-tie text-amber-600 dark:text-amber-400"></i>
                                </div>
                                <select name="role_id" id="role_id"
                                    class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-amber-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-amber-500/10 transition-all text-gray-900 dark:text-white appearance-none cursor-pointer">
                                    <option value="">-- Không chọn chức vụ --</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>
                                            {{ ucfirst($role->name) }}
                                        </option>
                                    @endforeach
                                </select>
                                <i
                                    class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                            </div>
                            @error('role_id')
                                <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Thông tin bổ sung (ẩn/hiện theo chức vụ) -->
                    @php
                        $hasRoleOld = old('role_id') ? true : false;
                    @endphp
                    <div id="extra-fields" class="{{ $hasRoleOld ? '' : 'hidden' }}">
                        <div
                            class="bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 rounded-xl p-6 border-2 border-indigo-100 dark:border-indigo-800">
                            <div class="flex items-center gap-2 mb-6">
                                <div class="w-1 h-6 bg-gradient-to-b from-indigo-500 to-purple-600 rounded-full"></div>
                                <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Thông tin liên hệ</h2>
                                <span
                                    class="ml-auto text-xs font-medium text-indigo-600 dark:text-indigo-400 bg-indigo-100 dark:bg-indigo-900/40 px-3 py-1 rounded-full">
                                    Bắt buộc khi có chức vụ
                                </span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                <!-- Email -->
                                <div class="group">
                                    <label for="email"
                                        class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                        Email <span class="text-red-500" id="email-required-mark"
                                            style="{{ $hasRoleOld ? '' : 'display:none' }}">*</span>
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 bg-white dark:bg-slate-700 rounded-lg flex items-center justify-center group-focus-within:bg-indigo-50 dark:group-focus-within:bg-indigo-900/30 transition-colors">
                                            <i
                                                class="fa-solid fa-envelope text-indigo-600 dark:text-indigo-400 text-sm"></i>
                                        </div>
                                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                                            placeholder="email@fit.hitc.edu.vn"
                                            class="w-full h-12 pl-14 pr-4 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400 text-sm"
                                            {{ $hasRoleOld ? '' : 'disabled' }}>
                                    </div>
                                    @error('email')
                                        <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <!-- Số điện thoại -->
                                <div class="group">
                                    <label for="phone"
                                        class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                        Số điện thoại <span class="text-red-500" id="phone-required-mark"
                                            style="{{ $hasRoleOld ? '' : 'display:none' }}">*</span>
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 bg-white dark:bg-slate-700 rounded-lg flex items-center justify-center group-focus-within:bg-green-50 dark:group-focus-within:bg-green-900/30 transition-colors">
                                            <i
                                                class="fa-solid fa-phone text-green-600 dark:text-green-400 text-sm"></i>
                                        </div>
                                        <input type="text" id="phone" name="phone"
                                            value="{{ old('phone') }}" placeholder="0912345678"
                                            class="w-full h-12 pl-14 pr-4 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-green-500 focus:ring-4 focus:ring-green-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400 text-sm"
                                            {{ $hasRoleOld ? '' : 'disabled' }}>
                                    </div>
                                    @error('phone')
                                        <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <!-- Trạng thái -->
                                <div class="group">
                                    <label for="status"
                                        class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                        Trạng thái <span class="text-red-500" id="status-required-mark"
                                            style="{{ $hasRoleOld ? '' : 'display:none' }}">*</span>
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 bg-white dark:bg-slate-700 rounded-lg flex items-center justify-center group-focus-within:bg-blue-50 dark:group-focus-within:bg-blue-900/30 transition-colors">
                                            <i
                                                class="fa-solid fa-toggle-on text-blue-600 dark:text-blue-400 text-sm"></i>
                                        </div>
                                        <select name="status" id="status"
                                            class="w-full h-12 pl-14 pr-4 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-gray-900 dark:text-white appearance-none cursor-pointer text-sm"
                                            {{ $hasRoleOld ? '' : 'disabled' }}>
                                            <option value="1" @selected(old('status', 1) == 1)>✓ Đang hoạt động
                                            </option>
                                            <option value="0" @selected(old('status') === '0')>✕ Ngừng hoạt động
                                            </option>
                                        </select>
                                        <i
                                            class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                                    </div>
                                    @error('status')
                                        <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Footer Actions -->
                <div class="bg-gray-50 dark:bg-slate-900/50 px-8 py-6 border-t border-gray-200 dark:border-slate-700">
                    <div class="flex justify-end gap-4">
                        <a href="{{ route('admin.student.index') }}"
                            class="px-6 py-3 bg-white dark:bg-slate-700 hover:bg-gray-50 dark:hover:bg-slate-600 text-gray-700 dark:text-white text-sm font-semibold rounded-xl border-2 border-gray-300 dark:border-slate-600 transition-all shadow-sm hover:shadow">
                            <i class="fas fa-times mr-2"></i> Hủy bỏ
                        </a>
                        <button type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-sm font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                            <i class="fas fa-plus mr-2"></i> Thêm sinh viên
                        </button>
                    </div>
                </div>
            </form>


        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
            <!-- Tips Card -->
            <div class="bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-lightbulb text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-lg mb-2">Lưu ý:</h4>
                        <ul class="space-y-1 text-sm text-blue-100">
                            <li>• Điểm hoạt động sẽ được khởi tạo bằng 0.</li>
                            <li>• LLCT được cập nhật bằng tool bên trang Công cụ</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-emerald-600 rounded-2xl p-6 text-white shadow-xl">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-file text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-lg mb-2">Phương thức khác</h4>
                        <p class="text-sm text-green-100 mb-3">Nhập danh sách sinh viên với file Execl</p>
                        <a href="{{ route('admin.student.import') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg text-sm font-semibold transition-all">
                            <i class="fa-solid fa-file"></i>
                            <span>Chuyển sang nhập danh sách</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-slot:footer>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const roleSelect = document.getElementById('role_id');
                const extra = document.getElementById('extra-fields');

                const email = document.getElementById('email');
                const phone = document.getElementById('phone');
                const status = document.getElementById('status');

                const emailMark = document.getElementById('email-required-mark');
                const phoneMark = document.getElementById('phone-required-mark');
                const statusMark = document.getElementById('status-required-mark');

                function setRequired(on) {
                    email.required = on;
                    phone.required = on;
                    status.required = on;

                    email.disabled = !on;
                    phone.disabled = !on;
                    status.disabled = !on;

                    emailMark.style.display = on ? '' : 'none';
                    phoneMark.style.display = on ? '' : 'none';
                    statusMark.style.display = on ? '' : 'none';
                }

                function toggleExtra() {
                    const hasRole = !!roleSelect.value;
                    if (hasRole) {
                        extra.classList.remove('hidden');
                        // Smooth scroll to extra fields
                        setTimeout(() => {
                            extra.scrollIntoView({
                                behavior: 'smooth',
                                block: 'nearest'
                            });
                        }, 100);
                    } else {
                        extra.classList.add('hidden');
                    }
                    setRequired(hasRole);
                }

                roleSelect.addEventListener('change', toggleExtra);
                toggleExtra();
            });
        </script>
    </x-slot:footer>
</x-layout-admin>
