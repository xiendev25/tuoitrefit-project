<x-layout-admin>
    <x-slot:title>Quản lý Liên hệ</x-slot:title>

    <div class="max-w-[1600px] mx-auto">
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-4">
                    <div
                        class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fa-solid fa-envelope-open-text text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Quản lý Liên hệ</h1>
                        <nav aria-label="breadcrumb" class="text-sm font-medium text-gray-500 dark:text-slate-400 mt-1">
                            <ol class="flex items-center space-x-2">
                                <li>
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Trang
                                        chủ</a>
                                </li>
                                <li><i class="fas fa-chevron-right text-xs"></i></li>
                                <li class="text-gray-700 dark:text-slate-300">Liên hệ</li>
                            </ol>
                        </nav>
                    </div>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('admin.contact.trash') }}"
                        class="px-5 py-3 bg-rose-600 hover:bg-rose-700 text-white rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center gap-2 font-semibold">
                        <i class="fas fa-trash"></i>
                        <span class="hidden sm:inline">Thùng rác</span>
                    </a>
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <div
                class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50">
                <form action="{{ route('admin.contact.index') }}" method="GET" class="space-y-4">

                    <div class="flex items-center gap-2 mb-4">
                        <div
                            class="w-8 h-8 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-filter text-indigo-600 dark:text-indigo-400"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Bộ lọc & Tìm kiếm</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="group">
                            <label class="block text-xs font-semibold mb-2 text-gray-600 dark:text-slate-400">
                                <i class="fa-solid fa-toggle-on mr-1"></i> Trạng thái
                            </label>
                            <div class="relative">
                                <select name="status" onchange="this.form.submit()"
                                    class="w-full h-11 pl-4 pr-10 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white text-sm appearance-none cursor-pointer">
                                    <option value="">Tất cả trạng thái</option>
                                    <option value="1" @selected(request('status') === '1')>Đã xử lý</option>
                                    <option value="0" @selected(request('status') === '0')>Chưa xử lý</option>
                                </select>
                                <i
                                    class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>

                        <div class="md:col-span-3    group">
                            <label class="block text-xs font-semibold mb-2 text-gray-600 dark:text-slate-400">
                                <i class="fa-solid fa-magnifying-glass mr-1"></i> Tìm kiếm
                            </label>
                            <div class="relative">
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 w-8 h-8 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-indigo-100 dark:group-focus-within:bg-indigo-900/50 transition-colors">
                                    <i class="fas fa-search text-indigo-600 dark:text-indigo-400 text-sm"></i>
                                </div>
                                <input type="text" name="search" placeholder="Tìm tên, email, SĐT, nội dung..."
                                    value="{{ request('search') }}"
                                    class="w-full h-11 pl-14 pr-24 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white text-sm placeholder:text-gray-400">
                                <button type="submit"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 px-4 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-xs font-semibold transition-all">
                                    Tìm
                                </button>
                            </div>
                        </div>
                    </div>

                    @if (request('status') !== null || request('root') || request('search'))
                        <div class="flex items-center gap-2 flex-wrap pt-2">
                            <span class="text-xs font-semibold text-gray-600 dark:text-slate-400">Đang lọc:</span>
                            @if (request('status') !== null)
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-lg text-xs font-semibold">
                                    {{ request('status') == '1' ? 'Đã xử lý' : 'Chưa xử lý' }}
                                    <a href="{{ route('admin.contact.index', array_filter(['root' => request('root'), 'search' => request('search')])) }}"
                                        class="hover:text-green-900">
                                        <i class="fa-solid fa-xmark"></i>
                                    </a>
                                </span>
                            @endif
                            @if (request('search'))
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 rounded-lg text-xs font-semibold">
                                    "{{ request('search') }}"
                                    <a href="{{ route('admin.contact.index', array_filter(['status' => request('status'), 'root' => request('root')])) }}"
                                        class="hover:text-purple-900">
                                        <i class="fa-solid fa-xmark"></i>
                                    </a>
                                </span>
                            @endif
                            <a href="{{ route('admin.contact.index') }}"
                                class="text-xs text-red-600 hover:text-red-700 dark:text-red-400 font-semibold">
                                <i class="fa-solid fa-filter-circle-xmark mr-1"></i> Xóa tất cả
                            </a>
                        </div>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead
                        class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-slate-700/80 dark:to-slate-800/80 border-b-2 border-gray-200 dark:border-slate-600">
                        <tr>
                            <th class="px-6 py-4 text-left">
                                <div
                                    class="flex items-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-user text-indigo-600 dark:text-indigo-400"></i>
                                    Người liên hệ
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left">
                                <div
                                    class="flex items-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-file-alt text-gray-600 dark:text-gray-400"></i>
                                    Nội dung
                                </div>
                            </th>
                            <th class="px-6 py-4 text-center">
                                <div
                                    class="flex items-center justify-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-toggle-on text-green-600 dark:text-green-400"></i>
                                    Trạng thái
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left">
                                <div
                                    class="flex items-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-clock text-amber-600 dark:text-amber-400"></i>
                                    Thời gian
                                </div>
                            </th>
                            <th class="px-6 py-4 text-center">
                                <div
                                    class="flex items-center justify-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-cog text-gray-600 dark:text-gray-400"></i>
                                    Hành động
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                        @forelse($contacts as $row)
                            <tr
                                class="hover:bg-gradient-to-r hover:from-indigo-50/50 hover:to-purple-50/50 dark:hover:from-indigo-900/10 dark:hover:to-purple-900/10 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-md flex-shrink-0">
                                            <i class="fa-solid fa-user text-white"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900 dark:text-white">
                                                {{ $row->full_name }}</div>
                                            <div class="text-xs text-gray-500 dark:text-slate-400">
                                                {{ $row->email }} @if ($row->phone)
                                                    • {{ $row->phone }}
                                                @endif
                                            </div>
                                            @if ($row->reply_id)
                                                <div
                                                    class="text-[11px] text-amber-600 dark:text-amber-400 mt-1 font-medium">
                                                    <i class="fa-solid fa-reply mr-1"></i> Trả lời cho
                                                    #{{ $row->reply_id }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="text-gray-700 dark:text-slate-300 line-clamp-2 max-w-xs"
                                        title="{{ strip_tags($row->message) }}">
                                        {{ Str::limit(strip_tags($row->message), 120) }}
                                    </div>
                                </td>


                                <td class="px-6 py-4 text-center">
                                    @if ($row->status)
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-lg text-xs font-semibold">
                                            <i class="fa-solid fa-check text-[10px]"></i>
                                            Đã xử lý
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 rounded-lg text-xs font-semibold">
                                            <i class="fa-solid fa-clock text-[10px]"></i>
                                            Chưa xử lý
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="text-gray-700 dark:text-slate-300 text-xs font-medium">
                                        {{ optional($row->created_at)->format('H:i') }}
                                    </div>
                                    <div class="text-gray-500 dark:text-slate-400 text-xs">
                                        {{ optional($row->created_at)->format('d/m/Y') }}
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.contact.show', $row->id) }}"
                                            class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 hover:bg-blue-200 dark:hover:bg-blue-900/50 text-blue-600 dark:text-blue-400 rounded-lg flex items-center justify-center transition-all hover:scale-110"
                                            title="Xem chi tiết">
                                            <i class="far fa-eye"></i>
                                        </a>
                                        <form action="{{ route('admin.contact.delete', $row->id) }}" method="POST"
                                            onsubmit="return confirm('Chuyển liên hệ này vào thùng rác?');"
                                            class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="w-8 h-8 bg-red-100 dark:bg-red-900/30 hover:bg-red-200 dark:hover:bg-red-900/50 text-red-600 dark:text-red-400 rounded-lg flex items-center justify-center transition-all hover:scale-110"
                                                title="Xóa">
                                                <i class="far fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-24 h-24 bg-gray-100 dark:bg-slate-700 rounded-full flex items-center justify-center mb-4">
                                            <i
                                                class="fa-solid fa-envelope-open-text text-4xl text-gray-400 dark:text-slate-500"></i>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Không tìm
                                            thấy liên hệ</h3>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($contacts->hasPages())
                <div class="p-6 border-t border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50">
                    {{ $contacts->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layout-admin>
