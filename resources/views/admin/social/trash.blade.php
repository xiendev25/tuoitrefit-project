<x-layout-admin>
    <x-slot:title>Thùng rác - Social</x-slot:title> {{-- Changed title slot --}}

    <div class="max-w-7xl mx-auto">

        <div class="mb-6">
            {{-- Updated route and text --}}
            <a href="{{ route('admin.social.index') }}"
                class="inline-flex items-center gap-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Quay lại danh sách social</span>
            </a>
        </div>

        <div class="mb-8">
            <div class="flex items-center gap-4">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-rose-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-trash text-white text-2xl"></i>
                </div>
                <div>
                    {{-- Updated title and description --}}
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Thùng rác - Social</h1>
                    <p class="text-gray-500 dark:text-slate-400 text-sm mt-1">
                        Quản lý các mục social đã xóa - Có thể khôi phục hoặc xóa vĩnh viễn
                    </p>
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead
                        class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-slate-700/80 dark:to-slate-800/80 border-b-2 border-gray-200 dark:border-slate-600">
                        {{-- Updated table headers --}}
                        <tr>
                            <th class="px-6 py-4 text-left">
                                <div
                                    class="flex items-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-heading text-rose-600 dark:text-rose-400"></i>
                                    Tiêu đề
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left">
                                <div
                                    class="flex items-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-hashtag text-purple-600 dark:text-purple-400"></i>
                                    Nền tảng
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left">
                                <div
                                    class="flex items-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-at text-blue-600 dark:text-blue-400"></i>
                                    Username / Link
                                </div>
                            </th>
                            <th class="px-6 py-4 text-center">
                                <div
                                    class="flex items-center justify-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-clock text-amber-600 dark:text-amber-400"></i>
                                    Xóa lúc
                                </div>
                            </th>
                            <th class="px-6 py-4 text-center">
                                <div
                                    class="flex items-center justify-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-tools text-gray-600 dark:text-gray-400"></i>
                                    Hành động
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                        {{-- Updated loop variable and data display --}}
                        @forelse ($socials as $row)
                            <tr
                                class="hover:bg-gradient-to-r hover:from-rose-50/50 hover:to-red-50/50 dark:hover:from-rose-900/10 dark:hover:to-red-900/10 transition-colors">

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 bg-gradient-to-br from-rose-500 to-red-600 rounded-xl flex items-center justify-center shadow-md flex-shrink-0 opacity-60">
                                            <i class="fa-solid fa-share-nodes text-white text-lg"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900 dark:text-white line-through">
                                                {{ $row->title }}</div>
                                            <div class="text-xs text-gray-500 dark:text-slate-400">ID:
                                                {{ $row->id }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 rounded-lg text-xs font-semibold">
                                        @if ($row->social_icon?->icon)
                                            <i class="{{ $row->social_icon->icon }} text-[10px]"></i>
                                        @endif
                                        {{ $row->social_icon?->name ?? '—' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <span class="text-xs text-gray-600 dark:text-slate-400 line-clamp-1"
                                        title="{{ $row->username }}">
                                        {{ $row->username ?? '—' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <div class="flex flex-col items-center gap-1">
                                        <div class="flex items-center gap-2 text-gray-700 dark:text-slate-300">
                                            <i class="fa-regular fa-calendar text-amber-500 text-xs"></i>
                                            <span
                                                class="font-medium text-xs">{{ optional($row->deleted_at)->format('d/m/Y') }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 text-gray-500 dark:text-slate-400">
                                            <i class="fa-regular fa-clock text-amber-500 text-xs"></i>
                                            <span class="text-xs">{{ optional($row->deleted_at)->format('H:i') }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">
                                        {{-- Updated route and styling --}}
                                        <form action="{{ route('admin.social.restore', $row->id) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            @method('PUT') {{-- Assuming PUT/PATCH for restore --}}
                                            <button type="submit"
                                                class="group relative px-4 py-2 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white rounded-lg text-xs font-semibold shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center gap-2"
                                                title="Khôi phục social link">
                                                <i class="fas fa-undo"></i>
                                                <span>Khôi phục</span>
                                            </button>
                                        </form>

                                        {{-- Updated route, confirmation, and styling --}}
                                        <form action="{{ route('admin.social.destroy', $row->id) }}" method="POST"
                                            onsubmit="return confirm('⚠️ CẢNH BÁO: Xóa vĩnh viễn mục social [{{ $row->title }}]?\n\nHành động này KHÔNG THỂ HOÀN TÁC!');"
                                            class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="group relative px-4 py-2 bg-gradient-to-r from-rose-600 to-red-600 hover:from-rose-700 hover:to-red-700 text-white rounded-lg text-xs font-semibold shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center gap-2"
                                                title="Xóa vĩnh viễn - Không thể hoàn tác">
                                                <i class="fas fa-times"></i>
                                                <span>Xóa vĩnh viễn</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-16 text-center"> {{-- Adjusted colspan --}}
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-24 h-24 bg-gray-100 dark:bg-slate-700 rounded-full flex items-center justify-center mb-4">
                                            <i
                                                class="fa-solid fa-trash-can text-4xl text-gray-400 dark:text-slate-500"></i>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Thùng rác
                                            trống</h3>
                                        {{-- Updated text --}}
                                        <p class="text-gray-500 dark:text-slate-400 text-sm mb-4">Không có mục social
                                            nào
                                            trong thùng rác</p>
                                        {{-- Updated route and text --}}
                                        <a href="{{ route('admin.social.index') }}"
                                            class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold transition-all">
                                            <i class="fas fa-arrow-left mr-2"></i> Quay lại danh sách
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Updated variable --}}
            @if ($socials->hasPages())
                <div class="p-6 border-t border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50">
                    {{ $socials->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layout-admin>
