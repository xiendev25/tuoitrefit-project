<x-layout-admin>
    <x-slot:title>Chỉnh sửa Thông báo</x-slot:title>

    <div class="max-w-5xl mx-auto">
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-3">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-pen-to-square text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Chỉnh sửa: {{ $notification->title }}
                    </h1>
                    <p class="text-gray-500 dark:text-slate-400 text-sm mt-1">
                        Cập nhật nội dung thông báo.
                    </p>
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <form action="{{ route('admin.notification.update', $notification) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-8 space-y-8">

                    <div>
                        <div class="flex items-center gap-2 mb-6">
                            <div class="w-1 h-6 bg-gradient-to-b from-indigo-500 to-purple-600 rounded-full"></div>
                            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Nội dung Thông báo</h2>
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
                                        value="{{ old('title', $notification->title) }}"
                                        placeholder="Nhập tiêu đề thông báo..."
                                        class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                </div>
                                @error('title')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="group">
                                <label for="content"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Nội dung <span class="text-red-500">*</span>
                                </label>
                                {{-- Textarea with ID 'content' for TinyMCE --}}
                                <textarea name="content" id="content" placeholder="Nhập nội dung chi tiết cho thông báo..." rows="15"
                                    class="w-full p-4 rounded-lg bg-gray-100 dark:bg-slate-700/50 border border-gray-300 dark:border-slate-600 focus:ring-2 focus:ring-indigo-500 text-gray-900 dark:text-white">{{ old('content', $notification->content ?? ($notification->message ?? '')) }}</textarea>
                                @error('content')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center gap-2 mb-6">
                            <div class="w-1 h-6 bg-gradient-to-b from-blue-500 to-cyan-600 rounded-full"></div>
                            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Cấu hình</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="group">
                                <label for="link"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Link (tùy chọn)
                                </label>
                                <div class="relative">
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-blue-50 dark:bg-blue-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-blue-100 dark:group-focus-within:bg-blue-900/50 transition-colors">
                                        <i class="fa-solid fa-link text-blue-600 dark:text-blue-400"></i>
                                    </div>
                                    <input type="text" id="link" name="link"
                                        value="{{ old('link', $notification->link) }}"
                                        placeholder="/duong-dan hoặc https://..."
                                        class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-blue-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-blue-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                </div>
                                @error('link')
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
                                        <option value="1" @selected(old('status', $notification->status) == 1)>✓ Hiển thị</option>
                                        <option value="0" @selected(old('status', $notification->status) == 0)>✕ Ẩn</option>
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
                        <a href="{{ route('admin.notification.index') }}"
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

    {{-- TinyMCE Script Slot --}}
    <x-slot:footer>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/7.9.1/tinymce.min.js" referrerpolicy="origin"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                tinymce.init({
                    selector: 'textarea#content',
                    license_key: 'gpl',
                    entity_encoding: "raw",
                    plugins: 'preview importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media table charmap pagebreak nonbreaking anchor insertdatetime advlist lists wordcount help charmap quickbars emoticons accordion',
                    toolbar: 'undo redo | accordion accordionremove | blocks | bold italic underline strikethrough | align numlist bullist | link image | table media | lineheight outdent indent| forecolor backcolor removeformat | charmap emoticons | code fullscreen preview | save print | pagebreak anchor codesample | ltr rtl',
                    height: 500,

                    autosave_ask_before_unload: true,
                    autosave_interval: '30s',
                    autosave_prefix: '{path}{query}-{id}-',
                    autosave_restore_when_empty: false,
                    autosave_retention: '2m',

                    skin: (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'oxide-dark' : 'oxide'),
                    content_css: (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' :
                        'default'),
                });
            });
        </script>
    </x-slot:footer>
</x-layout-admin>
