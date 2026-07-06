<x-layout-admin>
    <x-slot:title>Chỉnh sửa Social</x-slot:title>

    <div class="max-w-5xl mx-auto">
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-3">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-pen-to-square text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Chỉnh sửa: {{ $social->title }}</h1>
                    <p class="text-gray-500 dark:text-slate-400 text-sm mt-1">
                        Cập nhật thông tin chi tiết cho social link.
                    </p>
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <form action="{{ route('admin.social.update', $social) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-8 space-y-8">

                    <div>
                        <div class="flex items-center gap-2 mb-6">
                            <div class="w-1 h-6 bg-gradient-to-b from-indigo-500 to-purple-600 rounded-full"></div>
                            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Thông tin Social</h2>
                        </div>

                        <div class="space-y-5">
                            <div class="group">
                                <label for="title"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Tiêu đề <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-indigo-100 dark:group-focus-within:bg-indigo-900/50 transition-colors">
                                        <i class="fa-solid fa-heading text-indigo-600 dark:text-indigo-400"></i>
                                    </div>
                                    <input type="text" id="title" name="title" required
                                        value="{{ old('title', $social->title) }}"
                                        placeholder="VD: Fanpage Khoa CNTT, Kênh TikTok CLB..."
                                        class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                </div>
                                @error('title')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="group">
                                <label for="username"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Username / Link tùy chỉnh
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-gray-50 dark:bg-gray-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-gray-100 dark:group-focus-within:bg-gray-900/50 transition-colors">
                                        <i class="fa-solid fa-at text-gray-600 dark:text-gray-400"></i>
                                    </div>
                                    <input type="text" id="username" name="username"
                                        value="{{ old('username', $social->username) }}"
                                        placeholder="VD: fit.hitc hoặc https://custom.link"
                                        class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-gray-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-gray-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                </div>
                                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">Hệ thống sẽ tự ghép với link
                                    gốc của nền tảng nếu có. Nhập link đầy đủ nếu muốn ghi đè.</p>
                                @error('username')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="group">
                                    <label for="social_id"
                                        class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                        Nền tảng <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-purple-50 dark:bg-purple-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-purple-100 dark:group-focus-within:bg-purple-900/50 transition-colors">
                                            <i class="fa-solid fa-hashtag text-purple-600 dark:text-purple-400"></i>
                                        </div>
                                        <select name="social_id" id="social_id" required
                                            class="w-full h-14 pl-16 pr-10 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-purple-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-purple-500/10 transition-all text-gray-900 dark:text-white appearance-none cursor-pointer">
                                            <option value="" disabled>— Chọn nền tảng —</option>
                                            @foreach ($icons as $ic)
                                                <option value="{{ $ic->id }}" @selected(old('social_id', $social->social_id) == $ic->id)>
                                                    {{ $ic->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <i
                                            class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                                    </div>
                                    @error('social_id')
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
                                            class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-green-50 dark:bg-green-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-green-100 dark:group-focus-within:bg-green-900/50 transition-colors">
                                            <i class="fa-solid fa-toggle-on text-green-600 dark:text-green-400"></i>
                                        </div>
                                        <select name="status" id="status" required
                                            class="w-full h-14 pl-16 pr-10 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-green-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-green-500/10 transition-all text-gray-900 dark:text-white appearance-none cursor-pointer">
                                            <option value="1" @selected(old('status', $social->status) == 1)>✓ Hiển thị</option>
                                            <option value="0" @selected(old('status', $social->status) == 0)>✕ Ẩn</option>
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

                </div>

                <div class="bg-gray-50 dark:bg-slate-900/50 px-8 py-6 border-t border-gray-200 dark:border-slate-700">
                    <div class="flex justify-end gap-4">
                        <a href="{{ route('admin.social.index') }}"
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
