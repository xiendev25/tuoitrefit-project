<x-layout-admin>
    <x-slot:title>Chi tiết Thông báo: {{ $notification->title ?? 'N/A' }}</x-slot:title>

    <div class="max-w-7xl mx-auto space-y-6">

        @php
            $title = $notification->title ?? 'Không có tiêu đề';
            $status = (bool) ($notification->status ?? false);
            $statusText = $status ? 'Đang hiển thị' : 'Đã tắt';
            $statusColor = $status ? 'green' : 'rose';
            $statusIcon = $status ? 'check-circle' : 'eye-slash'; // Changed icon for 'hidden'
            $audience = $notification->audience ?? 'Tất cả';
            $channel = $notification->channel ?? 'Nội bộ';
        @endphp

        <div>
            <a href="{{ route('admin.notification.index') }}"
                class="inline-flex items-center gap-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Quay lại danh sách</span>
            </a>
        </div>

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <div class="h-32 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 relative">
                <div class="absolute inset-0 bg-black/10"></div>
            </div>

            <div class="relative px-6 md:px-8 pb-8">

                <div class="flex flex-col sm:flex-row items-start sm:items-end gap-6 -mt-16 mb-6">
                    {{-- Notification Icon --}}
                    <div class="relative">
                        <div
                            class="h-32 w-32 rounded-2xl flex items-center justify-center font-bold text-5xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white shadow-2xl border-4 border-white dark:border-slate-800 flex-shrink-0">
                            <i class="fa-solid fa-bullhorn"></i>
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
                                <i class="fa-regular fa-clock text-indigo-500 w-4 text-center"></i>
                                Tạo: <strong
                                    class="font-medium">{{ optional($notification->created_at)->format('d/m/Y H:i') ?: '—' }}</strong>
                            </span>
                            <span class="text-gray-300 dark:text-slate-600 hidden sm:inline">•</span>
                            <span class="inline-flex items-center gap-1.5 whitespace-nowrap">
                                <i class="fa-regular fa-pen-to-square text-purple-500 w-4 text-center"></i>
                                Sửa: <strong
                                    class="font-medium">{{ optional($notification->updated_at)->format('d/m/Y H:i') ?: '—' }}</strong>
                            </span>
                            @if (!empty($notification->published_at))
                                <span class="text-gray-300 dark:text-slate-600 hidden sm:inline">•</span>
                                <span class="inline-flex items-center gap-1.5 whitespace-nowrap">
                                    <i class="fa-solid fa-rocket text-amber-500 w-4 text-center"></i>
                                    Phát: <strong
                                        class="font-medium">{{ optional($notification->published_at)->format('d/m/Y H:i') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <a href="{{ route('admin.notification.edit', $notification->id) }}"
                        class="group relative px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center gap-2 font-semibold flex-shrink-0">
                        <i class="fas fa-edit"></i>
                        <span>Chỉnh sửa</span>
                        <div
                            class="absolute -inset-1 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl blur opacity-30 group-hover:opacity-50 transition-opacity -z-10">
                        </div>
                    </a>
                </div>


                <div
                    class="p-6 rounded-xl bg-gray-50 dark:bg-slate-700/40 border border-gray-200 dark:border-slate-600">
                    <div class="flex items-center gap-2 mb-3">
                        <div
                            class="w-9 h-9 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center">
                            <i class="fa-solid fa-align-left text-indigo-600 dark:text-indigo-400"></i>
                        </div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">Nội dung chi tiết</h3>
                    </div>
                    <div
                        class="prose prose-sm dark:prose-invert max-w-none text-gray-800 dark:text-slate-200 leading-relaxed">
                        {!! nl2br(e($notification->content ?? ($notification->message ?? '—'))) !!}
                    </div>
                </div>

            </div>
        </div>

        @if (!empty($notification->attachments) && is_iterable($notification->attachments))
            <div
                class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                <div
                    class="p-6 md:p-8 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-12 h-12 bg-sky-100 dark:bg-sky-900/30 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-paperclip text-sky-600 dark:text-sky-400 text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Tệp đính kèm</h2>
                            <p class="text-sm text-gray-500 dark:text-slate-400 mt-0.5">
                                Các tệp được đính kèm trong thông báo này
                            </p>
                        </div>
                    </div>
                </div>
                <ul class="divide-y divide-gray-100 dark:divide-slate-700 p-6 md:p-8">
                    @foreach ($notification->attachments as $file)
                        <li class="py-3 flex items-center gap-3">
                            <div
                                class="w-8 h-8 rounded-lg bg-sky-100 dark:bg-sky-900/30 flex items-center justify-center flex-shrink-0">
                                <i class="fa-regular fa-file text-sky-600 dark:text-sky-400"></i>
                            </div>
                            <a href="{{ $file['url'] ?? '#' }}" target="_blank"
                                class="text-sm text-sky-600 dark:text-sky-400 hover:underline font-medium truncate"
                                title="{{ $file['name'] ?? basename($file['url'] ?? '') }}">
                                {{ $file['name'] ?? basename($file['url'] ?? '') }}
                            </a>
                            <a href="{{ $file['url'] ?? '#' }}" target="_blank"
                                class="ml-auto text-gray-400 hover:text-sky-500 text-xs">
                                <i class="fa-solid fa-download"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

    </div>
</x-layout-admin>
