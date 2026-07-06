<x-layout-admin>
    <x-slot:title>Chi tiết liên hệ #{{ $contact->id }}</x-slot:title>

    <div class="max-w-7xl mx-auto space-y-6">

        <div>
            <a href="{{ route('admin.contact.index') }}"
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
                    <div class="relative">
                        <div
                            class="h-32 w-32 rounded-2xl flex items-center justify-center font-bold text-5xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white shadow-2xl border-4 border-white dark:border-slate-800 flex-shrink-0">
                            <i class="fa-solid fa-envelope-open-text"></i>
                        </div>
                    </div>

                    <div class="flex-grow">
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-2">
                            #{{ $contact->id }} — {{ $contact->full_name }}
                        </h1>
                        <div
                            class="flex flex-wrap items-center gap-x-4 gap-y-1 text-gray-600 dark:text-slate-400 text-sm">
                            <span class="flex items-center gap-1.5 whitespace-nowrap">
                                <i class="fa-solid fa-envelope text-blue-500 w-4 text-center"></i>
                                <span class="font-medium">{{ $contact->email }}</span>
                            </span>
                            @if ($contact->phone)
                                <span class="text-gray-300 dark:text-slate-600 hidden sm:inline">•</span>
                                <span class="flex items-center gap-1.5 whitespace-nowrap">
                                    <i class="fa-solid fa-phone text-green-500 w-4 text-center"></i>
                                    <span class="font-medium">{{ $contact->phone }}</span>
                                </span>
                            @endif
                            <span class="text-gray-300 dark:text-slate-600 hidden sm:inline">•</span>
                            <span class="flex items-center gap-1.5 whitespace-nowrap">
                                <i class="fa-solid fa-clock text-amber-500 w-4 text-center"></i>
                                <span
                                    class="font-medium">{{ optional($contact->created_at)->format('d/m/Y H:i') }}</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div
                    class="mt-8 p-6 bg-gray-50 dark:bg-slate-700/50 rounded-xl border border-gray-200 dark:border-slate-700">
                    <h4 class="text-sm font-semibold text-gray-700 dark:text-slate-300 mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-comment-dots text-indigo-500"></i>
                        Nội dung gốc
                    </h4>
                    <div class="prose prose-sm dark:prose-invert max-w-none text-gray-800 dark:text-slate-200">
                        {!! nl2br(e($contact->message)) !!}</div>
                </div>

            </div>
        </div>

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <div
                class="p-6 md:p-8 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-comments text-indigo-600 dark:text-indigo-400 text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Phản hồi</h2>
                            <p class="text-sm text-gray-500 dark:text-slate-400 mt-0.5">
                                Tin nhắn phản hồi
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6 md:p-8 space-y-4">
                @if ($contact->reply != null)
                    <div
                        class="p-4 rounded-lg border border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/40">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <div class="font-semibold text-gray-800 dark:text-white">
                                    {{ $contact->reply->full_name }}</div>
                                <div class="text-xs text-gray-500 dark:text-slate-400">
                                    {{ $contact->reply->email }} @if ($contact->reply->phone)
                                        • {{ $contact->reply->phone }}
                                    @endif
                                </div>
                            </div>
                            <div class="text-xs text-gray-500 dark:text-slate-400 text-right whitespace-nowrap">
                                {{ optional($contact->reply->created_at)->format('H:i') }} <br />
                                {{ optional($contact->reply->created_at)->format('d/m/Y') }}
                            </div>
                        </div>
                        <div class="prose prose-sm dark:prose-invert max-w-none text-gray-700 dark:text-slate-300 mb-2">
                            {!! nl2br(e($contact->reply->message)) !!}
                        </div>
                    </div>
                @else
                    <div class="text-sm text-center text-gray-500 dark:text-slate-400 py-8">
                        <i class="fa-solid fa-comment-slash text-3xl mb-2"></i>
                        <p>Chưa có phản hồi nào.</p>
                    </div>

                @endif

            </div>
            @if ($contact->status == 0)
                <div class="p-6 md:p-8 border-t border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50">
                    <form action="{{ route('admin.contact.reply', $contact->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="quick-reply-message"
                                class="block text-sm mb-2 font-semibold text-gray-700 dark:text-slate-300">
                                <i class="fa-solid fa-reply mr-1"></i> Trả lời nhanh
                            </label>
                            <textarea name="message" id="quick-reply-message" rows="4" required placeholder="Nhập nội dung trả lời..."
                                class="w-full px-4 py-3 rounded-lg bg-white dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400 text-sm">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-500 text-xs mt-1 flex items-center gap-1"><i
                                        class="fa-solid fa-circle-exclamation"></i>{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <button type="submit"
                                class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-sm font-semibold rounded-lg shadow-md hover:shadow-lg transition-all transform hover:scale-105 flex items-center gap-2">
                                <i class="fa-solid fa-paper-plane"></i> Gửi trả lời
                            </button>
                        </div>
                    </form>
                </div>
            @endif

        </div>

    </div>
</x-layout-admin>
