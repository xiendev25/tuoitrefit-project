<x-layout-admin>
    <x-slot:title>Chi tiết Chức vụ: {{ $role->name }}</x-slot:title>

    <div class="max-w-7xl mx-auto space-y-6">

        @php
            // Chuẩn bị dữ liệu cho lưới thông tin
            $roleName = $role->name;
            // THAY ĐỔI: Loại bỏ (int) để hỗ trợ số thập phân cho điểm chức vụ
            $point = $role->point; 
            $memberCount = $members->total(); 
        @endphp

        <div>
            <a href="{{ route('admin.role.index') }}"
                class="inline-flex items-center gap-2 text-gray-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Quay lại danh sách</span>
            </a>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
            <div class="h-32 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 relative">
                <div class="absolute inset-0 bg-black/10"></div>
            </div>

            <div class="relative px-6 md:px-8 pb-8">
                <div class="flex flex-col sm:flex-row items-start sm:items-end gap-6 -mt-16 mb-6">
                    <div class="relative flex-shrink-0">
                        <div class="h-32 w-32 rounded-2xl flex items-center justify-center font-bold text-5xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white shadow-2xl border-4 border-white dark:border-slate-800">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                    </div>

                    <div class="flex-grow">
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-2">{{ $roleName }}</h1>
                        @if ($role->description)
                            <p class="text-gray-600 dark:text-slate-400 text-sm">{{ $role->description }}</p>
                        @endif
                        <div class="text-xs text-gray-500 dark:text-slate-500 mt-1">ID: {{ $role->id }}</div>
                    </div>

                    <a href="{{ route('admin.role.edit', $role->id) }}"
                        class="group relative px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center gap-2 font-semibold flex-shrink-0">
                        <i class="fas fa-edit"></i>
                        <span>Chỉnh sửa</span>
                        <div class="absolute -inset-1 bg-gradient-to-r from-amber-500 to-orange-500 rounded-xl blur opacity-30 group-hover:opacity-50 transition-opacity -z-10"></div>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-xl p-5 border-2 border-green-200 dark:border-green-800">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-green-100 dark:bg-green-900/50 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-star text-green-600 dark:text-green-400"></i>
                            </div>
                            <div>
                                <div class="text-xs text-green-600 dark:text-green-400 font-medium">Điểm cộng mặc định</div>
                                <div class="font-bold text-3xl text-green-600 dark:text-green-400">
                                    {{-- Hiển thị điểm số thực --}}
                                    {{ $point + 0 }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50 rounded-xl p-5 border border-gray-200 dark:border-slate-600">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-white dark:bg-slate-700 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-users text-blue-600 dark:text-blue-400"></i>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 dark:text-slate-400 font-medium">Số SV đang giữ</div>
                                <div class="font-bold text-3xl text-blue-600 dark:text-blue-400">{{ $memberCount }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50 rounded-xl p-5 border border-gray-200 dark:border-slate-600 flex items-center justify-center">
                        <div class="text-center text-gray-400 dark:text-slate-500">
                            <i class="fa-solid fa-circle-info text-3xl mb-2"></i>
                            <p class="text-xs">Thông tin bổ sung</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
            <div class="p-6 md:p-8 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-users text-indigo-600 dark:text-indigo-400 text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Sinh viên đang giữ chức vụ</h2>
                            <p class="text-sm text-gray-500 dark:text-slate-400 mt-0.5">Danh sách sinh viên hiện tại.</p>
                        </div>
                    </div>
                    @if ($members->isNotEmpty())
                        <div class="hidden sm:flex items-center gap-2 px-4 py-2 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg">
                            <span class="text-sm font-semibold text-indigo-700 dark:text-indigo-300">{{ $members->total() }} sinh viên</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-slate-700/80 dark:to-slate-800/80 border-b-2 border-gray-200 dark:border-slate-600 uppercase text-xs font-bold text-gray-700 dark:text-slate-300 tracking-wider">
                        <tr>
                            <th class="px-6 py-4 text-left">Sinh viên</th>
                            <th class="px-6 py-4 text-center">MSSV</th>
                            <th class="px-6 py-4 text-center">Lớp</th>
                            <th class="px-6 py-4 text-center">Điểm HĐ</th>
                            <th class="px-6 py-4 text-left">Liên hệ</th>
                            <th class="px-6 py-4 text-left">Gán lúc</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                        @forelse ($members as $row)
                            <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-md text-white font-bold text-sm">
                                            {{ strtoupper(mb_substr($row->student->full_name ?? '?', 0, 1, 'UTF-8')) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.student.show', $row->student_code) }}" class="font-semibold text-gray-900 dark:text-white hover:text-indigo-600 transition-colors">
                                                {{ $row->student->full_name ?? 'N/A' }}
                                            </a>
                                            <div class="text-xs text-gray-500">ID: {{ $row->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1.5 bg-blue-100 text-blue-700 rounded-lg text-xs font-semibold">{{ $row->student_code }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1.5 bg-purple-100 text-purple-700 rounded-lg text-xs font-semibold">{{ $row->student->class ?? 'N/A' }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-100 text-green-700 rounded-lg text-xs font-semibold">
                                        <i class="fa-solid fa-star text-[10px]"></i>
                                        {{-- THAY ĐỔI: Loại bỏ (int) để hiển thị số thập phân --}}
                                        {{ $row->student->total_activity_point ?? 0 }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-xs space-y-0.5 text-gray-600 dark:text-slate-300">
                                        @if ($row->email) <div class="flex items-center gap-1.5"><i class="fa-solid fa-envelope text-slate-400 w-3"></i>{{ $row->email }}</div> @endif
                                        @if ($row->phone) <div class="flex items-center gap-1.5"><i class="fa-solid fa-phone text-slate-400 w-3"></i>{{ $row->phone }}</div> @endif
                                        @if (!$row->email && !$row->phone) <span class="text-gray-400">—</span> @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-gray-700 dark:text-slate-300 text-xs font-medium">{{ optional($row->created_at)->format('H:i') }}</div>
                                    <div class="text-gray-500 text-xs">{{ optional($row->created_at)->format('d/m/Y') }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-16 text-center text-gray-500">Chưa có sinh viên nào được gán chức vụ này.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($members->hasPages())
                <div class="p-6 border-t border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50">
                    {{ $members->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layout-admin>