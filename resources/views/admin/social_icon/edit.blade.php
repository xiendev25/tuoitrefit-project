<x-layout-admin>
    <x-slot:title>Chỉnh sửa Social Icon</x-slot:title>

    <div class="max-w-5xl mx-auto">
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-3">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-pen-to-square text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Chỉnh sửa: {{ $icon->name }}</h1>
                    <p class="text-gray-500 dark:text-slate-400 text-sm mt-1">
                        Cập nhật thông tin chi tiết cho social icon.
                    </p>
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <form action="{{ route('admin.socialIcon.update', $icon) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-8 space-y-8">

                    <div>
                        <div class="flex items-center gap-2 mb-6">
                            <div class="w-1 h-6 bg-gradient-to-b from-indigo-500 to-purple-600 rounded-full"></div>
                            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Thông tin Icon</h2>
                        </div>

                        <div class="space-y-5">
                            <div class="group">
                                <label for="name"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Tên nền tảng <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-indigo-100 dark:group-focus-within:bg-indigo-900/50 transition-colors">
                                        <i class="fa-solid fa-font text-indigo-600 dark:text-indigo-400"></i>
                                    </div>
                                    <input type="text" id="name" name="name" required
                                        value="{{ old('name', $icon->name) }}"
                                        placeholder="VD: Facebook, YouTube, TikTok..."
                                        class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                </div>
                                @error('name')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="group">
                                    <label for="link"
                                        class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                        Link gốc (tùy chọn)
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-blue-50 dark:bg-blue-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-blue-100 dark:group-focus-within:bg-blue-900/50 transition-colors">
                                            <i class="fa-solid fa-link text-blue-600 dark:text-blue-400"></i>
                                        </div>
                                        <input type="url" id="link" name="link"
                                            value="{{ old('link', $icon->link) }}" placeholder="https://facebook.com/"
                                            class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-blue-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-blue-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Link này sẽ được ghép với
                                        username của Social.</p>
                                    @error('link')
                                        <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div class="group">
                                    <label for="icon"
                                        class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                        Icon class (tùy chọn)
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-purple-50 dark:bg-purple-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-purple-100 dark:group-focus-within:bg-purple-900/50 transition-colors">
                                            <i class="fa-solid fa-icons text-purple-600 dark:text-purple-400"></i>
                                        </div>
                                        <input type="text" id="icon" name="icon"
                                            value="{{ old('icon', $icon->icon) }}" placeholder="fa-brands fa-facebook"
                                            class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-purple-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-purple-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Sử dụng class Font Awesome
                                        (vd: fa-brands fa-...).</p>
                                    @error('icon')
                                        <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="bg-gray-50 dark:bg-slate-900/50 px-8 py-6 border-t border-gray-200 dark:border-slate-700">
                    <div class="flex justify-end gap-4">
                        <a href="{{ route('admin.socialIcon.index') }}"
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
