<x-layout-admin>
    <x-slot:title>Chỉnh sửa Chức vụ</x-slot:title>

    <div class="max-w-5xl mx-auto">
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-3">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-user-pen text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Chỉnh sửa: {{ $role->name }}</h1>
                    <p class="text-gray-500 dark:text-slate-400 text-sm mt-1">
                        Cập nhật thông tin chi tiết cho chức vụ.
                    </p>
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <form action="{{ route('admin.role.update', $role) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-8 space-y-8">

                    <div>
                        <div class="flex items-center gap-2 mb-6">
                            <div class="w-1 h-6 bg-gradient-to-b from-indigo-500 to-purple-600 rounded-full"></div>
                            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Thông tin Chức vụ</h2>
                        </div>

                        <div class="space-y-5">
                            <div class="group">
                                <label for="name"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Tên chức vụ <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-indigo-100 dark:group-focus-within:bg-indigo-900/50 transition-colors">
                                        <i class="fa-solid fa-user-tag text-indigo-600 dark:text-indigo-400"></i>
                                    </div>
                                    <input type="text" id="name" name="name" required
                                        value="{{ old('name', $role->name) }}"
                                        placeholder="VD: Lớp trưởng, Bí thư, BCH, CTV..."
                                        class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                </div>
                                @error('name')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="group">
                                <label for="point"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Điểm cộng mặc định <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-green-50 dark:bg-green-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-green-100 dark:group-focus-within:bg-green-900/50 transition-colors">
                                        <i class="fa-solid fa-star text-green-600 dark:text-green-400"></i>
                                    </div>
                                    <input type="number" id="point" name="point" min="0" required
                                        value="{{ old('point', $role->point ?? 0) }}" placeholder="0"
                                        class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-green-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-green-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                </div>
                                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Điểm này sẽ tự động cộng cho
                                    sinh viên khi được gán chức vụ.</p>
                                @error('point')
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
                        <a href="{{ route('admin.role.index') }}"
                            class="px-6 py-3 bg-white dark:bg-slate-700 hover:bg-gray-50 dark:hover:bg-slate-600 text-gray-700 dark:text-white text-sm font-semibold rounded-xl border-2 border-gray-300 dark:border-slate-600 transition-all shadow-sm hover:shadow">
                            <i class="fas fa-times mr-2"></i> Hủy bỏ
                        </a>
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
