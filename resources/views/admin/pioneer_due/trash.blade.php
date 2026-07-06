<x-layout-admin>
    <x-slot:title>Thùng rác - Đoàn phí</x-slot:title>

    <div class="max-w-7xl mx-auto">

        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route('admin.pioneerDue.index') }}"
                class="inline-flex items-center gap-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Quay lại danh sách đoàn phí</span>
            </a>
        </div>

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-4">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-rose-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg">
                    <i class="fa-solid fa-trash text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Thùng rác</h1>
                    <p class="text-gray-500 dark:text-slate-400 text-sm mt-1">
                        Quản lý bản ghi đoàn phí đã xóa - Có thể khôi phục hoặc xóa vĩnh viễn
                    </p>
                </div>
            </div>
        </div>

        <!-- Main Card -->
        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead
                        class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-slate-700/80 dark:to-slate-800/80 border-b-2 border-gray-200 dark:border-slate-600">
                        <tr>
                            <th class="px-6 py-4 text-left">
                                <div
                                    class="flex items-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-user text-emerald-600 dark:text-emerald-400"></i>
                                    Sinh viên
                                </div>
                            </th>
                            <th class="px-6 py-4 text-center">
                                <div
                                    class="flex items-center justify-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-id-card text-blue-600 dark:text-blue-400"></i>
                                    MSSV
                                </div>
                            </th>
                            <th class="px-6 py-4 text-center">
                                <div
                                    class="flex items-center justify-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-calendar text-indigo-600 dark:text-indigo-400"></i>
                                    Năm
                                </div>
                            </th>
                            <th class="px-6 py-4 text-right">
                                <div
                                    class="flex items-center justify-end gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-coins text-amber-600 dark:text-amber-400"></i>
                                    Số tiền
                                </div>
                            </th>
                            <th class="px-6 py-4 text-center">
                                <div
                                    class="flex items-center justify-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-toggle-on text-green-600 dark:text-green-400"></i>
                                    Trạng thái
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
                        @forelse ($dues as $row)
                            <tr
                                class="hover:bg-gradient-to-r hover:from-rose-50/50 hover:to-red-50/50 dark:hover:from-rose-900/10 dark:hover:to-red-900/10 transition-colors">

                                <!-- Student name -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-xl flex items-center justify-center shadow-md flex-shrink-0 opacity-60">
                                            <span class="text-white font-bold text-sm">
                                                {{ strtoupper(substr($row->student->full_name ?? 'N', 0, 1)) }}
                                            </span>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900 dark:text-white">
                                                {{ $row->student->full_name ?? '—' }}
                                            </div>
                                            <div class="text-xs text-gray-500 dark:text-slate-400">
                                                Lớp: {{ $row->student->class ?? '—' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- MSSV -->
                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-lg text-xs font-semibold">
                                        <i class="fa-solid fa-hashtag text-[10px]"></i>
                                        {{ $row->student_code }}
                                    </span>
                                </td>

                                <!-- Year -->
                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-lg text-xs font-semibold">
                                        <i class="fa-regular fa-calendar text-[10px]"></i>
                                        {{ $row->year }}
                                    </span>
                                </td>

                                <!-- Amount -->
                                <td class="px-6 py-4 text-right">
                                    <span class="font-semibold text-gray-900 dark:text-white">
                                        {{ number_format((float) $row->amount, 0, ',', '.') }} đ
                                    </span>
                                </td>

                                <!-- Status -->
                                <td class="px-6 py-4 text-center">
                                    @if ((int) $row->status === 1)
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-lg text-xs font-semibold">
                                            <i class="fa-solid fa-check-double text-[10px]"></i>
                                            Đã đóng (đủ 3)
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 rounded-lg text-xs font-semibold">
                                            <i class="fa-solid fa-exclamation-circle text-[10px]"></i>
                                            Chưa đủ
                                        </span>
                                    @endif
                                </td>

                                <!-- Deleted at -->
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

                                <!-- Actions -->
                                <td class="px-6 py-4">
                                    <div class="flex justify-center gap-2">

                                        <!-- Restore -->
                                        <form action="{{ route('admin.pioneerDue.restore', $row->id) }}" method="POST"
                                            class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="group relative px-4 py-2 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white rounded-lg text-xs font-semibold shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center gap-2"
                                                title="Khôi phục">
                                                <i class="fas fa-undo"></i>
                                                <span>Khôi phục</span>
                                            </button>
                                        </form>

                                        <!-- Force delete -->
                                        <form action="{{ route('admin.pioneerDue.destroy', $row->id) }}" method="POST"
                                            onsubmit="return confirm('⚠️ CẢNH BÁO: Xóa vĩnh viễn bản ghi đoàn phí MSSV {{ $row->student_code }} (năm {{ $row->year }})?\n\nHành động này KHÔNG THỂ HOÀN TÁC!');"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="group relative px-4 py-2 bg-gradient-to-r from-rose-600 to-red-600 hover:from-rose-700 hover:to-red-700 text-white rounded-lg text-xs font-semibold shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center gap-2"
                                                title="Xóa vĩnh viễn">
                                                <i class="fas fa-times"></i>
                                                <span>Xóa vĩnh viễn</span>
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
                                                class="fa-solid fa-trash-can text-4xl text-gray-400 dark:text-slate-500"></i>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Thùng rác
                                            trống</h3>
                                        <p class="text-gray-500 dark:text-slate-400 text-sm mb-4">Không có bản ghi đoàn
                                            phí trong thùng rác</p>
                                        <a href="{{ route('admin.pioneerDue.index') }}"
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

            <!-- Pagination -->
            @if ($dues->hasPages())
                <div class="p-6 border-t border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50">
                    {{ $dues->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layout-admin>
