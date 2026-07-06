<x-layout-admin>
    <x-slot:title>Chi tiết Bài viết: {{ $post->title ?? 'N/A' }}</x-slot:title>

    <div class="max-w-7xl mx-auto space-y-6">

        @php
            $title = $post->title ?? 'Không có tiêu đề';
            $topicName = optional($post->topic)->name ?? ($post->category ?? 'Chưa phân loại');
            $status = (bool) ($post->status ?? false);
            $statusText = $status ? 'Xuất bản / Hiển thị' : 'Nháp / Ẩn';
            $statusColor = $status ? 'green' : 'gray'; // Use gray for draft/hidden
            $statusIcon = $status ? 'check-circle' : 'eye-slash'; // Use eye-slash for hidden
            $views = (int) ($post->views ?? 0);
        @endphp

        <div>
            <a href="{{ route('admin.post.index') }}"
                class="inline-flex items-center gap-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Quay lại danh sách</span>
            </a>
        </div>

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            @if (!empty($post->image) || !empty($post->thumbnail))
                <div class="h-64 bg-gray-200 dark:bg-slate-700 relative">
                    <img src="{{ asset('storage/' . ($post->image ?? $post->thumbnail)) }}" alt="{{ $title }}"
                        class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-black/10"></div>
                </div>
            @else
                <div class="h-32 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 relative">
                    <div class="absolute inset-0 bg-black/10"></div>
                </div>
            @endif


            <div class="relative px-6 md:px-8 pb-8">

                <div
                    class="flex flex-col sm:flex-row items-start sm:items-end gap-6 {{ !empty($post->image) || !empty($post->thumbnail) ? '-mt-16' : 'pt-8' }} mb-6">
                    {{-- Post Icon Box --}}
                    <div class="relative flex-shrink-0">
                        <div
                            class="h-32 w-32 rounded-2xl flex items-center justify-center font-bold text-5xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white shadow-2xl border-4 border-white dark:border-slate-800">
                            <i class="fa-solid fa-newspaper"></i>
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-{{ $statusColor }}-500 rounded-xl border-4 border-white dark:border-slate-800 flex items-center justify-center"
                            title="{{ $statusText }}">
                            <i class="fa-solid fa-{{ $statusIcon }} text-white text-sm"></i>
                        </div>
                    </div>

                    <div class="flex-grow">
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-2">
                            {{ $title }}
                        </h1>
                        {{-- Meta Info --}}
                        <div
                            class="flex flex-wrap items-center gap-x-4 gap-y-1 text-gray-600 dark:text-slate-400 text-sm">
                            <span class="inline-flex items-center gap-1.5 whitespace-nowrap">
                                <i class="fa-solid fa-folder-open text-amber-500 w-4 text-center"></i>
                                Chuyên mục: <strong class="font-medium">{{ $topicName }}</strong>
                            </span>
                            <span class="text-gray-300 dark:text-slate-600 hidden sm:inline">•</span>
                            <span class="inline-flex items-center gap-1.5 whitespace-nowrap">
                                <i class="fa-regular fa-user text-purple-500 w-4 text-center"></i>
                                Tác giả: <strong class="font-medium">Admin</strong> {{-- Assuming Admin --}}
                            </span>
                            <span class="text-gray-300 dark:text-slate-600 hidden sm:inline">•</span>
                            <span class="inline-flex items-center gap-1.5 whitespace-nowrap">
                                <i class="fa-regular fa-calendar text-indigo-500 w-4 text-center"></i>
                                Tạo: <strong
                                    class="font-medium">{{ optional($post->created_at)->format('d/m/Y H:i') ?: '—' }}</strong>
                            </span>
                            @if (!empty($post->published_at))
                                <span class="text-gray-300 dark:text-slate-600 hidden sm:inline">•</span>
                                <span class="inline-flex items-center gap-1.5 whitespace-nowrap">
                                    <i class="fa-solid fa-rocket text-green-600 w-4 text-center"></i>
                                    Phát hành: <strong
                                        class="font-medium">{{ optional($post->published_at)->format('d/m/Y H:i') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <a href="{{ route('admin.post.edit', $post->id) }}"
                        class="group relative px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center gap-2 font-semibold flex-shrink-0">
                        <i class="fas fa-edit"></i>
                        <span>Chỉnh sửa</span>
                        <div
                            class="absolute -inset-1 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl blur opacity-30 group-hover:opacity-50 transition-opacity -z-10">
                        </div>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div
                        class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50 rounded-xl p-5 border border-gray-200 dark:border-slate-600">
                        <div class="flex items-center gap-3 mb-2">
                            <div
                                class="w-10 h-10 bg-white dark:bg-slate-700 rounded-lg flex items-center justify-center">
                                <i
                                    class="fa-solid fa-toggle-on text-{{ $statusColor }}-600 dark:text-{{ $statusColor }}-400"></i>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 dark:text-slate-400 font-medium">Trạng thái</div>
                                <div class="font-bold text-gray-900 dark:text-white">
                                    {{ $statusText }}
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 text-xs text-gray-500 dark:text-slate-400">
                            ID: <span class="font-mono">{{ $post->id }}</span>
                        </div>
                    </div>

                    <div
                        class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50 rounded-xl p-5 border border-gray-200 dark:border-slate-600">
                        <div class="flex items-center gap-3 mb-2">
                            <div
                                class="w-10 h-10 bg-white dark:bg-slate-700 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-eye text-blue-600 dark:text-blue-400"></i>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 dark:text-slate-400 font-medium">Lượt xem</div>
                                <div class="font-bold text-3xl text-blue-600 dark:text-blue-400">
                                    {{ $views }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50 rounded-xl p-5 border border-gray-200 dark:border-slate-600">
                        <div class="flex items-center gap-3 mb-2">
                            <div
                                class="w-10 h-10 bg-white dark:bg-slate-700 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-link text-purple-600 dark:text-purple-400"></i>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 dark:text-slate-400 font-medium">Slug</div>
                                <div class="font-mono text-xs text-gray-700 dark:text-slate-300 break-all">
                                    {{ $post->slug ?? '—' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if (!empty($post->excerpt) || !empty($post->description))
                    <div
                        class="mb-8 p-6 rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-100 dark:border-amber-800">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fa-regular fa-file-lines text-amber-600 dark:text-amber-400"></i>
                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">Tóm tắt / Mô tả</h3>
                        </div>
                        <p class="text-sm leading-relaxed text-amber-900 dark:text-amber-200">
                            {{ $post->excerpt ?? $post->description }}
                        </p>
                    </div>
                @endif

                <div
                    class="p-6 rounded-xl bg-gray-50 dark:bg-slate-700/40 border border-gray-200 dark:border-slate-600">
                    <div class="flex items-center gap-2 mb-4">
                        <div
                            class="w-9 h-9 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                            <i class="fa-solid fa-align-left text-indigo-600 dark:text-indigo-400"></i>
                        </div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">Nội dung chi tiết</h3>
                    </div>
                    <div
                        class="prose prose-sm dark:prose-invert max-w-none text-gray-800 dark:text-slate-200 leading-7">
                        {!! $post->content ?? nl2br(e($post->content_text ?? '—')) !!}
                    </div>
                </div>

            </div>

            <div
                class="p-6 md:p-8 border-t border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50 space-y-6">

                @if (!empty($post->tags))
                    @php
                        $tags = is_string($post->tags)
                            ? array_filter(array_map('trim', explode(',', $post->tags)))
                            : (array) $post->tags;
                    @endphp
                    @if (count($tags))
                        <div>
                            <h4
                                class="text-sm font-semibold text-gray-700 dark:text-slate-300 mb-2 flex items-center gap-2">
                                <i class="fa-solid fa-tags text-sky-500"></i> Thẻ (Tags)
                            </h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($tags as $t)
                                    <span
                                        class="px-3 py-1 text-xs font-semibold rounded-lg bg-sky-100 dark:bg-sky-900/30 text-sky-700 dark:text-sky-300">
                                        #{{ $t }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endif

                @if (!empty($post->meta) && is_array($post->meta))
                    <div>
                        <h4
                            class="text-sm font-semibold text-gray-700 dark:text-slate-300 mb-2 flex items-center gap-2">
                            <i class="fa-solid fa-code text-purple-500"></i> Meta Data
                        </h4>
                        <ul
                            class="text-xs text-gray-600 dark:text-slate-400 space-y-1 list-disc list-inside bg-gray-100 dark:bg-slate-600/30 p-4 rounded-lg">
                            @foreach ($post->meta as $k => $v)
                                <li><strong class="font-medium">{{ $k }}:</strong>
                                    <code class="text-xs">{{ is_scalar($v) ? $v : json_encode($v) }}</code>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (!empty($post->source_url))
                    <div>
                        <h4
                            class="text-sm font-semibold text-gray-700 dark:text-slate-300 mb-2 flex items-center gap-2">
                            <i class="fa-solid fa-globe text-green-500"></i> Nguồn tham khảo
                        </h4>
                        <a href="{{ $post->source_url }}" target="_blank"
                            class="text-sm text-green-600 dark:text-green-400 hover:underline break-all inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-external-link-alt text-xs"></i> {{ $post->source_url }}
                        </a>
                    </div>
                @endif

            </div>


        </div>
    </div>
</x-layout-admin>
