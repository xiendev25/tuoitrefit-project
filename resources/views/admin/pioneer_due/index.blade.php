<x-layout-admin>
    <x-slot:title>Quản lý Đoàn phí</x-slot:title>

    <div class="max-w-[1600px] mx-auto">
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-4">
                    <div
                        class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fa-solid fa-money-bill-wave text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Quản lý Đoàn phí</h1>
                        <nav aria-label="breadcrumb" class="text-sm font-medium text-gray-500 dark:text-slate-400 mt-1">
                            <ol class="flex items-center space-x-2">
                                <li>
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors">Trang
                                        chủ</a>
                                </li>
                                <li><i class="fas fa-chevron-right text-xs"></i></li>
                                <li class="text-gray-700 dark:text-slate-300">Đoàn phí</li>
                            </ol>
                        </nav>
                    </div>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('admin.pioneerDue.create') }}"
                        class="group relative px-5 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center gap-2 font-semibold">
                        <i class="fas fa-plus"></i>
                        <span>Nhập tay</span>
                        <div
                            class="absolute -inset-1 bg-gradient-to-r from-emerald-600 to-teal-600 rounded-xl blur opacity-30 group-hover:opacity-50 transition-opacity -z-10">
                        </div>
                    </a>
                    <a href="{{ route('admin.pioneerDue.importForm') }}"
                        class="px-5 py-3 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center gap-2 font-semibold">
                        <i class="fas fa-file-import"></i>
                        <span class="hidden sm:inline">Import Excel</span>
                    </a>
                    <a href="{{ route('admin.pioneerDue.trash') }}"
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
                <form action="{{ route('admin.pioneerDue.index') }}" method="GET" class="space-y-4">

                    <div class="flex items-center gap-2 mb-4">
                        <div
                            class="w-8 h-8 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-filter text-emerald-600 dark:text-emerald-400"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Bộ lọc & Tìm kiếm</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="group">
                            <label class="block text-xs font-semibold mb-2 text-gray-600 dark:text-slate-400">
                                <i class="fa-solid fa-calendar mr-1"></i> Năm
                            </label>
                            <div class="relative">
                                <select name="year" onchange="this.form.submit()"
                                    class="w-full h-11 pl-4 pr-10 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all text-gray-900 dark:text-white text-sm appearance-none cursor-pointer">
                                    <option value="">Tất cả năm</option>
                                    @foreach ($years as $y)
                                        <option value="{{ $y }}" @selected(request('year') == $y)>
                                            {{ $y }}</option>
                                    @endforeach
                                </select>
                                <i
                                    class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>

                        <div class="group">
                            <label class="block text-xs font-semibold mb-2 text-gray-600 dark:text-slate-400">
                                <i class="fa-solid fa-toggle-on mr-1"></i> Trạng thái
                            </label>
                            <div class="relative">
                                <select name="status" onchange="this.form.submit()"
                                    class="w-full h-11 pl-4 pr-10 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all text-gray-900 dark:text-white text-sm appearance-none cursor-pointer">
                                    <option value="">Tất cả trạng thái</option>
                                    <option value="1" @selected(request('status') === '1')>Đã đóng</option>
                                    <option value="0" @selected(request('status') === '0')>Chưa đủ</option>
                                </select>
                                <i
                                    class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-xs"></i>
                            </div>
                        </div>

                        <div class="md:col-span-2 group">
                            <label class="block text-xs font-semibold mb-2 text-gray-600 dark:text-slate-400">
                                <i class="fa-solid fa-magnifying-glass mr-1"></i> Tìm kiếm
                            </label>
                            <div class="relative">
                                <div
                                    class="absolute left-4 top-1/2 -translate-y-1/2 w-8 h-8 bg-emerald-50 dark:bg-emerald-900/30 rounded-lg flex items-center justify-center group-focus-within:bg-emerald-100 dark:group-focus-within:bg-emerald-900/50 transition-colors">
                                    <i class="fas fa-search text-emerald-600 dark:text-emerald-400 text-sm"></i>
                                </div>
                                <input type="text" name="search" placeholder="Tìm MSSV, Họ tên..."
                                    value="{{ request('search') }}"
                                    class="w-full h-11 pl-14 pr-24 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all text-gray-900 dark:text-white text-sm placeholder:text-gray-400">
                                <button type="submit"
                                    class="absolute right-2 top-1/2 -translate-y-1/2 px-4 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold transition-all">
                                    Tìm
                                </button>
                            </div>
                        </div>
                    </div>

                    @if (request('year') || request('status') !== null || request('search'))
                        <div class="flex items-center gap-2 flex-wrap pt-2">
                            <span class="text-xs font-semibold text-gray-600 dark:text-slate-400">Đang lọc:</span>
                            @if (request('year'))
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-lg text-xs font-semibold">
                                    Năm {{ request('year') }}
                                    <a href="{{ route('admin.pioneerDue.index', array_filter(['status' => request('status'), 'search' => request('search')])) }}"
                                        class="hover:text-blue-900">
                                        <i class="fa-solid fa-xmark"></i>
                                    </a>
                                </span>
                            @endif
                            @if (request('status') !== null)
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-lg text-xs font-semibold">
                                    {{ request('status') == '1' ? 'Đã đóng' : 'Chưa đủ' }}
                                    <a href="{{ route('admin.pioneerDue.index', array_filter(['year' => request('year'), 'search' => request('search')])) }}"
                                        class="hover:text-green-900">
                                        <i class="fa-solid fa-xmark"></i>
                                    </a>
                                </span>
                            @endif
                            @if (request('search'))
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 rounded-lg text-xs font-semibold">
                                    "{{ request('search') }}"
                                    <a href="{{ route('admin.pioneerDue.index', array_filter(['year' => request('year'), 'status' => request('status')])) }}"
                                        class="hover:text-purple-900">
                                        <i class="fa-solid fa-xmark"></i>
                                    </a>
                                </span>
                            @endif
                            <a href="{{ route('admin.pioneerDue.index') }}"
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
                                    <i class="fa-solid fa-id-card text-emerald-600 dark:text-emerald-400"></i>
                                    MSSV
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left">
                                <div
                                    class="flex items-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-user text-blue-600 dark:text-blue-400"></i>
                                    Họ và tên
                                </div>
                            </th>
                            <th class="px-6 py-4 text-center">
                                <div
                                    class="flex items-center justify-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-calendar text-purple-600 dark:text-purple-400"></i>
                                    Năm
                                </div>
                            </th>
                            <th class="px-6 py-4 text-right">
                                <div
                                    class="flex items-center justify-end gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-coins text-amber-600 dark:text-amber-400"></i>
                                    Tiền đã đóng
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
                                    <i class="fa-solid fa-note-sticky text-gray-600 dark:text-gray-400"></i>
                                    Ghi chú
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
                        @forelse($dues as $row)
                            <tr
                                class="hover:bg-gradient-to-r hover:from-emerald-50/50 hover:to-teal-50/50 dark:hover:from-emerald-900/10 dark:hover:to-teal-900/10 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl flex items-center justify-center shadow-md flex-shrink-0">
                                            <i class="fa-solid fa-id-badge text-white text-lg"></i>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900 dark:text-white">
                                                {{ $row->student_code }}</div>
                                            <div class="text-xs text-gray-500 dark:text-slate-400">ID:
                                                {{ $row->id }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900 dark:text-white">
                                        {{ $row->student->full_name ?? 'N/A' }}</div>
                                    @if ($row->student && $row->student->class)
                                        <div class="text-xs text-gray-500 dark:text-slate-400">
                                            {{ $row->student->class }}</div>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 rounded-lg text-xs font-semibold">
                                        <i class="fa-solid fa-calendar-day text-[10px]"></i>
                                        {{ $row->school_year }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <div class="font-bold text-gray-900 dark:text-white text-base">
                                        {{ number_format((float) $row->amount, 0, ',', '.') }}đ
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    @if ($row->status)
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-lg text-xs font-semibold">
                                            <i class="fa-solid fa-check-circle text-[10px]"></i>
                                            Đã đóng
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 rounded-lg text-xs font-semibold">
                                            <i class="fa-solid fa-exclamation-circle text-[10px]"></i>
                                            Chưa đủ
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="text-gray-700 dark:text-slate-300 text-sm line-clamp-2 max-w-xs"
                                        title="{{ $row->note }}">
                                        {{ $row->note ?: '—' }}
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('admin.pioneerDue.edit', $row->id) }}"
                                            class="w-8 h-8 bg-amber-100 dark:bg-amber-900/30 hover:bg-amber-200 dark:hover:bg-amber-900/50 text-amber-600 dark:text-amber-400 rounded-lg flex items-center justify-center transition-all hover:scale-110"
                                            title="Chỉnh sửa">
                                            <i class="far fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.pioneerDue.delete', $row->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Chuyển bản ghi [{{ $row->student_code }}] vào thùng rác?');"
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
                                <td colspan="7" class="p-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-24 h-24 bg-gray-100 dark:bg-slate-700 rounded-full flex items-center justify-center mb-4">
                                            <i
                                                class="fa-solid fa-folder-open text-4xl text-gray-400 dark:text-slate-500"></i>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Không tìm
                                            thấy dữ liệu</h3>
                                        <p class="text-gray-500 dark:text-slate-400 text-sm mb-4">Thử điều chỉnh bộ lọc
                                            hoặc nhập dữ liệu mới</p>
                                        <div class="flex gap-3">
                                            <a href="{{ route('admin.pioneerDue.create') }}"
                                                class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-semibold transition-all">
                                                <i class="fas fa-plus mr-2"></i> Nhập tay
                                            </a>
                                            <a href="{{ route('admin.pioneerDue.importForm') }}"
                                                class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold transition-all">
                                                <i class="fas fa-file-import mr-2"></i> Import Excel
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($dues->hasPages())
                <div class="p-6 border-t border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50">
                    {{ $dues->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layout-admin>
