<x-layout-admin>
    <x-slot:title>Chỉnh sửa Bài viết</x-slot:title>

    <div class="max-w-5xl mx-auto">
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-3">
                <div
                    class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-pen-to-square text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Chỉnh sửa: {{ $post->title }}</h1>
                    <p class="text-gray-500 dark:text-slate-400 text-sm mt-1">
                        Cập nhật thông tin chi tiết cho bài viết.
                    </p>
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <form action="{{ route('admin.post.update', $post) }}" method="POST" enctype="multipart/form-data">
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
                                        value="{{ old('title', $post->title) }}" placeholder="Nhập tiêu đề bài viết"
                                        class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                </div>
                                @error('title')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                <div class="md:col-span-2 group">
                                    <label for="slug"
                                        class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                        Slug (tự sinh nếu bỏ trống)
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-gray-50 dark:bg-gray-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-gray-100 dark:group-focus-within:bg-gray-900/50 transition-colors">
                                            <i class="fa-solid fa-link text-gray-600 dark:text-gray-400"></i>
                                        </div>
                                        <input type="text" id="slug" name="slug"
                                            value="{{ old('slug', $post->slug) }}" placeholder="tieu-de-bai-viet"
                                            class="w-full h-14 pl-16 pr-4 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-gray-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-gray-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                    </div>
                                    @error('slug')
                                        <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div class="group">
                                    <label for="topic_id"
                                        class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                        Chủ đề (tùy chọn)
                                    </label>
                                    <div class="relative">
                                        <div
                                            class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-purple-50 dark:bg-purple-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-purple-100 dark:group-focus-within:bg-purple-900/50 transition-colors">
                                            <i class="fa-solid fa-folder-open text-purple-600 dark:text-purple-400"></i>
                                        </div>
                                        <select name="topic_id" id="topic_id"
                                            class="w-full h-14 pl-16 pr-10 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-purple-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-purple-500/10 transition-all text-gray-900 dark:text-white appearance-none cursor-pointer">
                                            <option value="">— Không chọn —</option>
                                            @foreach ($topics as $t)
                                                <option value="{{ $t->id }}" @selected(old('topic_id', $post->topic_id) == $t->id)>
                                                    {{ $t->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <i
                                            class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                                    </div>
                                    @error('topic_id')
                                        <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center gap-2 mb-6">
                            <div class="w-1 h-6 bg-gradient-to-b from-blue-500 to-cyan-600 rounded-full"></div>
                            <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Nội dung & Hình ảnh</h2>
                        </div>
                        <div class="space-y-5">
                            <div class="group">
                                <label for="image"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Ảnh đại diện (tùy chọn)
                                </label>
                                @if ($post->image)
                                    <div class="mb-2 flex items-center gap-3">
                                        <img src="{{ asset('storage/' . $post->image) }}" alt="Current image"
                                            class="h-16 w-auto rounded-lg shadow">
                                        <span class="text-xs text-gray-500 dark:text-slate-400">Ảnh hiện tại. Chọn file
                                            mới để thay đổi.</span>
                                    </div>
                                @endif
                                <input type="file" name="image" id="image" accept="image/*"
                                    class="block w-full text-sm text-gray-900 dark:text-gray-100 file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 dark:file:bg-blue-900/30 dark:file:text-blue-300 hover:file:bg-blue-100 dark:hover:file:bg-blue-900/50 transition-colors cursor-pointer border-2 border-dashed border-gray-300 dark:border-slate-600 rounded-xl p-3">
                                @error('image')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="group">
                                <label for="description"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Mô tả ngắn (tùy chọn)
                                </label>
                                <textarea name="description" id="description" placeholder="Nhập mô tả ngắn..." rows="4"
                                    class="w-full tinymce-editor p-4 rounded-lg bg-gray-100 dark:bg-slate-700/50 border border-gray-300 dark:border-slate-600 focus:ring-2 focus:ring-indigo-500 text-gray-900 dark:text-white">{{ old('description', $post->description) }}</textarea>
                                @error('description')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="group">
                                <label for="content"
                                    class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    Nội dung chi tiết <span class="text-red-500">*</span>
                                </label>
                                <textarea name="content" id="content" placeholder="Nhập nội dung bài viết..." rows="15"
                                    class="w-full tinymce-editor p-4 rounded-lg bg-gray-100 dark:bg-slate-700/50 border border-gray-300 dark:border-slate-600 focus:ring-2 focus:ring-indigo-500 text-gray-900 dark:text-white">{{ old('content', $post->content ?? ($post->content_text ?? '')) }}</textarea>
                                @error('content')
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
                                <div class="relative max-w-xs">
                                    <div
                                        class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 bg-green-50 dark:bg-green-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-green-100 dark:group-focus-within:bg-green-900/50 transition-colors">
                                        <i class="fa-solid fa-toggle-on text-green-600 dark:text-green-400"></i>
                                    </div>
                                    <select name="status" id="status" required
                                        class="w-full h-14 pl-16 pr-10 rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-green-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-green-500/10 transition-all text-gray-900 dark:text-white appearance-none cursor-pointer">
                                        <option value="1" @selected(old('status', $post->status) == 1)>✓ Hiển thị</option>
                                        <option value="0" @selected(old('status', $post->status) == 0)>✕ Ẩn</option>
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
                        <a href="{{ route('admin.post.index') }}"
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

    {{-- TinyMCE Script Slot & Slug Script --}}
    <x-slot:footer>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/7.9.1/tinymce.min.js" referrerpolicy="origin"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Slug generator
                const titleInput = document.getElementById('title');
                const slugInput = document.getElementById('slug');
                let wasAutoGenerated = slugInput.value === toSlug(titleInput.value); // Check initial state

                function toSlug(str) {
                    if (!str) return '';
                    return str.toLowerCase()
                        .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                        .replace(/đ/g, 'd')
                        .replace(/[^a-z0-9\s-]/g, '')
                        .trim().replace(/\s+/g, '-').replace(/-+/g, '-');
                }

                titleInput?.addEventListener('input', () => {
                    if (wasAutoGenerated) { // Only update if slug was initially empty or matched the auto-generated slug
                        slugInput.value = toSlug(titleInput.value);
                    }
                });

                slugInput?.addEventListener('input', () => {
                    // If user manually edits the slug, it's no longer considered auto-generated
                    wasAutoGenerated = false;
                });

                // TinyMCE Initialization
                const tinymceConfig = {
                    selector: 'textarea.tinymce-editor',
                    license_key: 'gpl',
                    plugins: 'preview importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media table charmap pagebreak nonbreaking anchor insertdatetime advlist lists wordcount help charmap quickbars emoticons accordion',
                    toolbar: 'undo redo | accordion accordionremove | blocks | bold italic underline strikethrough | align numlist bullist | link image | table media | lineheight outdent indent| forecolor backcolor removeformat | charmap emoticons | code fullscreen preview | save print | pagebreak anchor codesample | ltr rtl',
                    height: 400,

                    autosave_ask_before_unload: true,
                    autosave_interval: '30s',
                    autosave_prefix: '{path}{query}-{id}-',
                    autosave_restore_when_empty: false,
                    autosave_retention: '2m',

                    skin: (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'oxide-dark' : 'oxide'),
                    content_css: (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'default'),
                };

                tinymce.init({
                    ...tinymceConfig,
                    selector: 'textarea#description',
                    height: 200
                });

                tinymce.init({
                    ...tinymceConfig,
                    selector: 'textarea#content',
                    height: 600
                });
            });
        </script>
    </x-slot:footer>
</x-layout-admin>
