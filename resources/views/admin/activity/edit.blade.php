<x-layout-admin>
    <x-slot:title>Chỉnh sửa Hoạt động</x-slot:title>

    <div class="max-w-5xl mx-auto">
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-3">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-calendar-pen text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Chỉnh sửa:
                        {{ $activity->activity_name }}</h1>
                    <p class="text-gray-500 dark:text-slate-400 text-sm mt-1">
                        Cập nhật thông tin chi tiết cho hoạt động
                    </p>
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <form action="{{ route('admin.activity.update', $activity) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-8 space-y-8">

                    <div>
                        <div class="flex items-center gap-2 mb-6">
                            <div class="w-1 h-6 bg-gradient-to-b from-indigo-500 to-purple-600 rounded-full"></div>
                            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Thông tin cơ bản</h2>
                        </div>

                        <div class="space-y-5">
                            <div class="group">
                                <label for="activity_name"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Tên hoạt động <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-indigo-100 dark:group-focus-within:bg-indigo-900/50 transition-colors">
                                        <i class="fa-solid fa-calendar-check text-indigo-600 dark:text-indigo-400"></i>
                                    </div>
                                    <input type="text" id="activity_name" name="activity_name" required
                                        value="{{ old('activity_name', $activity->activity_name) }}"
                                        placeholder="Nhập tên hoạt động"
                                        class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                </div>
                                @error('activity_name')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="group">
                                <label for="description"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Mô tả (tùy chọn)
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute left-4 top-4 w-10 h-10 bg-gray-50 dark:bg-gray-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-gray-100 dark:group-focus-within:bg-gray-900/50 transition-colors">
                                        <i class="fa-solid fa-align-left text-gray-600 dark:text-gray-400"></i>
                                    </div>
                                    <textarea id="description" name="description" rows="4" placeholder="Nhập mô tả ngắn gọn về hoạt động"
                                        class="w-full pl-16 pr-4 py-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-gray-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-gray-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400 text-sm leading-6">{{ old('description', $activity->description) }}</textarea>
                                </div>
                                @error('description')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center gap-2 mb-6">
                            <div class="w-1 h-6 bg-gradient-to-b from-green-500 to-emerald-600 rounded-full"></div>
                            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Thiết lập</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-3">

                        <div class="group">
                            <label for="type"
                                class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                Loại hoạt động <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-blue-50 dark:bg-blue-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-blue-100 dark:group-focus-within:bg-blue-900/50 transition-colors">
                                    <i class="fa-solid fa-filter text-blue-600 dark:text-blue-400"></i>
                                </div>
                                <select name="type" id="type"
                                    class="w-full h-14 pl-16 pr-10 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-blue-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-blue-500/10 transition-all text-gray-900 dark:text-white appearance-none cursor-pointer">
                                    <option value="add" @selected(old('type', $activity->type) == 'add')>Điểm cộng</option>
                                    <option value="sub" @selected(old('type', $activity->type) === 'sub')>Điểm trừ</option>
                                </select>
                                <i
                                    class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                            </div>
                            @error('type')
                                <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="group">
                            <label for="is_attendance"
                                class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                Cho phép tự điểm danh <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-blue-50 dark:bg-blue-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-blue-100 dark:group-focus-within:bg-blue-900/50 transition-colors">
                                    <i class="fa-solid fa-filter text-blue-600 dark:text-blue-400"></i>
                                </div>
                                <select name="is_attendance" id="is_attendance"
                                    class="w-full h-14 pl-16 pr-10 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-blue-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-blue-500/10 transition-all text-gray-900 dark:text-white appearance-none cursor-pointer">
                                    <option value="0" @selected(old('is_attendance', $activity->is_attendance) == 0)>Không</option>
                                    <option value="1" @selected(old('is_attendance', $activity->is_attendance) == 1)>Có</option>
                                </select>
                                <i
                                    class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                            </div>
                            @error('is_attendance')
                                <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-3">
                            <div class="group">
                                <label for="point"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Điểm <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-green-50 dark:bg-green-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-green-100 dark:group-focus-within:bg-green-900/50 transition-colors">
                                        <i class="fa-solid fa-star text-green-600 dark:text-green-400"></i>
                                    </div>
                                    <input type="number" id="point" name="point" required step="0.1"
                                        value="{{ old('point', $activity->point) }}" placeholder="Nhập điểm cộng"
                                        class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-green-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-green-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                </div>
                                @error('point')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="group">
                                <label for="status"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Trạng thái
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-blue-50 dark:bg-blue-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-blue-100 dark:group-focus-within:bg-blue-900/50 transition-colors">
                                        <i class="fa-solid fa-toggle-on text-blue-600 dark:text-blue-400"></i>
                                    </div>
                                    <select name="status" id="status"
                                        class="w-full h-14 pl-16 pr-10 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-blue-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-blue-500/10 transition-all text-gray-900 dark:text-white appearance-none cursor-pointer">
                                        <option value="1" @selected(old('status', $activity->status) == 1)>✓ Đang mở</option>
                                        <option value="0" @selected(old('status', $activity->status) == 0)>✕ Đóng</option>
                                    </select>
                                    <i
                                        class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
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

                <div class="bg-gray-50 dark:bg-slate-900/50 px-8 py-6 border-t border-gray-200 dark:border-slate-700">
                    <div class="flex justify-end gap-4">
                        <a href="{{ route('admin.activity.index') }}"
                            class="px-6 py-3 bg-white dark:bg-slate-700 hover:bg-gray-50 dark:hover:bg-slate-600 text-gray-700 dark:text-white text-sm font-semibold rounded-xl border-2 border-gray-300 dark:border-slate-600 transition-all shadow-sm hover:shadow">
                            <i class="fas fa-times mr-2"></i> Hủy bỏ
                        </a>
                        {{-- Changed button text --}}
                        <button type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-sm font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                            <i class="fas fa-save mr-2"></i> Lưu thay đổi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-layout-admin>
