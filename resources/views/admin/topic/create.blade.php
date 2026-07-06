<x-layout-admin>
    <x-slot:title>Thêm Chủ đề mới</x-slot:title>

    <div class="max-w-5xl mx-auto">
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-3">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-folder-plus text-white text-xl"></i> {{-- Changed icon --}}
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Thêm Chủ đề mới</h1>
                    <p class="text-gray-500 dark:text-slate-400 text-sm mt-1">
                        Tạo chủ đề để nhóm các bài viết.
                    </p>
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <form action="{{ route('admin.topic.store') }}" method="POST">
                @csrf

                <div class="p-8 space-y-8">

                    <div>
                        <div class="flex items-center gap-2 mb-6">
                            <div class="w-1 h-6 bg-gradient-to-b from-indigo-500 to-purple-600 rounded-full"></div>
                            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Thông tin Chủ đề</h2>
                        </div>

                        <div class="space-y-5">
                            <div class="group">
                                <label for="name"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Tên chủ đề <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-indigo-100 dark:group-focus-within:bg-indigo-900/50 transition-colors">
                                        <i class="fa-solid fa-folder-open text-indigo-600 dark:text-indigo-400"></i>
                                    </div>
                                    <input type="text" id="name" name="name" required
                                        value="{{ old('name') }}" placeholder="Ví dụ: Tin tức, Sự kiện..."
                                        class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                </div>
                                @error('name')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="group">
                                <label for="slug"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Slug (tự sinh nếu bỏ trống)
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-gray-50 dark:bg-gray-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-gray-100 dark:group-focus-within:bg-gray-900/50 transition-colors">
                                        <i class="fa-solid fa-link text-gray-600 dark:text-gray-400"></i>
                                    </div>
                                    <input type="text" id="slug" name="slug" value="{{ old('slug') }}"
                                        placeholder="ten-chu-de"
                                        class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-gray-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-gray-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                </div>
                                @error('slug')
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
                                    <textarea id="description" name="description" rows="4" placeholder="Mô tả ngắn về chủ đề..."
                                        class="w-full pl-16 pr-4 py-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-gray-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-gray-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400 text-sm leading-6">{{ old('description') }}</textarea>
                                </div>
                                @error('description')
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
                                <div class="relative max-w-xs"> {{-- Limit width --}}
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-green-50 dark:bg-green-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-green-100 dark:group-focus-within:bg-green-900/50 transition-colors">
                                        <i class="fa-solid fa-toggle-on text-green-600 dark:text-green-400"></i>
                                    </div>
                                    <select name="status" id="status" required
                                        class="w-full h-14 pl-16 pr-10 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-green-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-green-500/10 transition-all text-gray-900 dark:text-white appearance-none cursor-pointer">
                                        <option value="1" @selected(old('status', 1) == 1)>✓ Hiển thị</option>
                                        <option value="0" @selected(old('status') == 0)>✕ Ẩn</option>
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
                        <a href="{{ route('admin.topic.index') }}"
                            class="px-6 py-3 bg-white dark:bg-slate-700 hover:bg-gray-50 dark:hover:bg-slate-600 text-gray-700 dark:text-white text-sm font-semibold rounded-xl border-2 border-gray-300 dark:border-slate-600 transition-all shadow-sm hover:shadow">
                            <i class="fas fa-times mr-2"></i> Hủy bỏ
                        </a>
                        <button type="submit"
                            class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-sm font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                            <i class="fas fa-plus mr-2"></i> Thêm Chủ đề
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Slug Script --}}
    <x-slot:footer>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const nameInput = document.getElementById('name');
                const slugInput = document.getElementById('slug');

                function toSlug(str) {
                    if (!str) return '';
                    return str.toLowerCase()
                        .normalize('NFD').replace(/[\u0300-\u036f]/g, '') // Remove accents
                        .replace(/đ/g, 'd') // Handle Vietnamese 'đ'
                        .replace(/[^a-z0-9\s-]/g, '') // Remove invalid chars
                        .trim() // Trim leading/trailing spaces
                        .replace(/\s+/g, '-') // Replace spaces with -
                        .replace(/-+/g, '-'); // Collapse multiple dashes
                }

                nameInput?.addEventListener('input', () => {
                    // Only auto-generate if slug is empty or was auto-generated previously
                    if (!slugInput.value || slugInput.getAttribute('data-generated') === 'true') {
                        slugInput.value = toSlug(nameInput.value);
                        slugInput.setAttribute('data-generated', 'true'); // Mark as auto-generated
                    }
                });

                slugInput?.addEventListener('input', () => {
                    // If user manually types in slug, remove the auto-generated flag
                    slugInput.removeAttribute('data-generated');
                });

                // Initialize flag on load if slug is empty
                if (!slugInput.value) {
                    slugInput.setAttribute('data-generated', 'true');
                }
            });
        </script>
    </x-slot:footer>
</x-layout-admin>
