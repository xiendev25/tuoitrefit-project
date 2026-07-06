<x-layout-admin>
    <x-slot:title>Quản lý Social Icons</x-slot:title>

    <div class="max-w-[1600px] mx-auto">
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-4">
                    <div
                        class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg">
                        {{-- Changed icon --}}
                        <i class="fa-solid fa-icons text-white text-2xl"></i>
                    </div>
                    <div>
                        {{-- Changed title --}}
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Quản lý Social Icons</h1>
                        <nav aria-label="breadcrumb" class="text-sm font-medium text-gray-500 dark:text-slate-400 mt-1">
                            {{-- Updated breadcrumb --}}
                            <ol class="flex items-center space-x-2">
                                <li>
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">Trang
                                        chủ</a>
                                </li>
                                <li><i class="fas fa-chevron-right text-xs"></i></li>
                                <li class="text-gray-700 dark:text-slate-300">Social Icons</li>
                            </ol>
                        </nav>
                    </div>
                </div>

                <div class="flex gap-3">
                    {{-- Updated route --}}
                    <a href="{{ route('admin.socialIcon.create') }}"
                        class="group relative px-5 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center gap-2 font-semibold">
                        <i class="fas fa-plus"></i>
                        <span>Thêm mới</span>
                        <div
                            class="absolute -inset-1 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl blur opacity-30 group-hover:opacity-50 transition-opacity -z-10">
                        </div>
                    </a>
                    {{-- Removed trash button as it's not in the original view --}}
                </div>
            </div>
        </div>

        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <div
                class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50">
                {{-- Updated form route --}}
                <form action="{{ route('admin.socialIcon.index') }}" method="GET" class="space-y-4">

                    <div class="flex items-center gap-2 mb-4">
                        <div
                            class="w-8 h-8 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-filter text-indigo-600 dark:text-indigo-400"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Tìm kiếm</h3>
                    </div>

                    {{-- Simplified grid for search only --}}
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="md:col-span-4 group"> {{-- Span full width --}}
                            <label class="block text-xs font-semibold mb-2 text-gray-600 dark:text-slate-400">
                                <i class="fa-solid fa-magnifying-glass mr-1"></i> Tìm kiếm
                            </label>
                            <div class="relative">
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 w-8 h-8 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-indigo-100 dark:group-focus-within:bg-indigo-900/50 transition-colors">
                                    <i class="fas fa-search text-indigo-600 dark:text-indigo-400 text-sm"></i>
                                </div>
                                {{-- Updated placeholder --}}
                                <input type="text" name="search" placeholder="Tìm tên, link, class icon…"
                                    value="{{ request('search') }}"
                                    class="w-full h-11 pl-14 pr-24 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white text-sm placeholder:text-gray-400">
                                <button type="submit"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 px-4 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-xs font-semibold transition-all">
                                    Tìm
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Simplified active filter display --}}
                    @if (request('search'))
                        <div class="flex items-center gap-2 flex-wrap pt-2">
                            <span class="text-xs font-semibold text-gray-600 dark:text-slate-400">Đang lọc:</span>
                            <span
                                class="inline-flex items-center gap-1.5 px-3 py-1 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 rounded-lg text-xs font-semibold">
                                "{{ request('search') }}"
                                <a href="{{ route('admin.socialIcon.index') }}" class="hover:text-purple-900">
                                    <i class="fa-solid fa-xmark"></i>
                                </a>
                            </span>
                            <a href="{{ route('admin.socialIcon.index') }}"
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
                        {{-- Updated table headers --}}
                        <tr>
                            <th class="px-6 py-4 text-left">
                                <div
                                    class="flex items-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-font text-indigo-600 dark:text-indigo-400"></i>
                                    Tên
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left">
                                <div
                                    class="flex items-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-link text-blue-600 dark:text-blue-400"></i>
                                    Link cơ sở
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left">
                                <div
                                    class="flex items-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-icons text-purple-600 dark:text-purple-400"></i>
                                    Icon Class
                                </div>
                            </th>
                            <th class="px-6 py-4 text-center">
                                <div
                                    class="flex items-center justify-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-eye text-green-600 dark:text-green-400"></i>
                                    Xem trước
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
                        {{-- Updated loop variable --}}
                        @forelse ($icons as $row)
                            <tr
                                class="hover:bg-gradient-to-r hover:from-indigo-50/50 hover:to-purple-50/50 dark:hover:from-indigo-900/10 dark:hover:to-purple-900/10 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-md flex-shrink-0">
                                            {{-- Show icon preview --}}
                                            @if ($row->icon)
                                                <i class="{{ $row->icon }} text-white text-lg"></i>
                                            @else
                                                <i class="fa-solid fa-icons text-white text-lg"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900 dark:text-white">
                                                {{ $row->name }}</div>
                                            <div class="text-xs text-gray-500 dark:text-slate-400">ID:
                                                {{ $row->id }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    @if ($row->link)
                                        <a href="{{ $row->link }}" target="_blank"
                                            class="text-sm text-blue-600 dark:text-blue-400 hover:underline"
                                            title="{{ $row->link }}">
                                            {{ Str::limit($row->link, 40) }}
                                        </a>
                                    @else
                                        <span class="text-gray-400 dark:text-slate-500 text-xs">—</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <code
                                        class="text-xs text-purple-600 dark:text-purple-400 bg-purple-100 dark:bg-purple-900/30 px-2 py-1 rounded">{{ $row->icon }}</code>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    @if ($row->icon)
                                        <i class="{{ $row->icon }} text-2xl text-gray-700 dark:text-slate-300"></i>
                                    @else
                                        <span class="text-gray-400 dark:text-slate-500 text-xs">—</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">
                                        {{-- Updated routes --}}
                                        <a href="{{ route('admin.socialIcon.edit', $row->id) }}"
                                            class="w-8 h-8 bg-amber-100 dark:bg-amber-900/30 hover:bg-amber-200 dark:hover:bg-amber-900/50 text-amber-600 dark:text-amber-400 rounded-lg flex items-center justify-center transition-all hover:scale-110"
                                            title="Chỉnh sửa">
                                            <i class="far fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.socialIcon.delete', $row->id) }}" method="POST"
                                            onsubmit="return confirm('Xoá icon [{{ $row->name }}]? Thao tác này không thể hoàn tác!');"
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
                                <td colspan="5" class="p-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-24 h-24 bg-gray-100 dark:bg-slate-700 rounded-full flex items-center justify-center mb-4">
                                            <i
                                                class="fa-solid fa-icons text-4xl text-gray-400 dark:text-slate-500"></i>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Không tìm
                                            thấy icon</h3>
                                        <p class="text-gray-500 dark:text-slate-400 text-sm mb-4">Thử điều chỉnh bộ lọc
                                            hoặc thêm icon mới</p>
                                        <a href="{{ route('admin.socialIcon.create') }}"
                                            class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold transition-all">
                                            <i class="fas fa-plus mr-2"></i> Thêm icon mới
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Updated variable --}}
            @if ($icons->hasPages())
                <div class="p-6 border-t border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50">
                    {{ $icons->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layout-admin>
