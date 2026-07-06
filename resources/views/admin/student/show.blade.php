<x-layout-admin>
    <x-slot:title>Chi tiết: {{ $student->full_name }}</x-slot:title>

    <div class="max-w-7xl mx-auto space-y-6">

        @php
            $name = $student->full_name;
            $initial = strtoupper(mb_substr($name, 0, 1, 'UTF-8'));
            $role = optional($student->student_roles)->role->name ?? null;
            $roleMap = [
                'Lớp trưởng' => [
                    'label' => 'Lớp trưởng',
                    'color' => 'amber',
                    'icon' => 'crown',
                ],
                'Bí thư' => ['label' => 'Bí thư', 'color' => 'red', 'icon' => 'medal'],
                'Ban Chấp Hành' => [
                    'label' => 'Ban Chấp Hành',
                    'color' => 'indigo',
                    'icon' => 'users-gear',
                ],
            ];
            $roleData = $roleMap[$role] ?? null;
        @endphp

        <div>
            <a href="{{ route('admin.student.index') }}"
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
                        <div class="h-32 w-32 rounded-2xl flex items-center justify-center font-bold text-5xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white shadow-2xl border-4 border-white dark:border-slate-800">
                            {{ $initial }}
                        </div>
                        <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-green-500 rounded-xl border-4 border-white dark:border-slate-800 flex items-center justify-center">
                            <i class="fa-solid fa-check text-white text-sm"></i>
                        </div>
                    </div>

                    <div class="flex-grow">
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-2">{{ $student->full_name }}</h1>
                        <div class="flex flex-wrap items-center gap-3 text-gray-600 dark:text-slate-400">
                            <span class="flex items-center gap-2">
                                <i class="fa-solid fa-id-card text-blue-500"></i>
                                <span class="font-semibold">{{ $student->student_code }}</span>
                            </span>
                            <span class="text-gray-300 dark:text-slate-600">•</span>
                            <span class="flex items-center gap-2">
                                <i class="fa-solid fa-users text-purple-500"></i>
                                <span class="font-semibold">{{ $student->class }}</span>
                            </span>
                        </div>
                    </div>

                    <a href="{{ route('admin.student.edit', $student->id) }}"
                        class="group relative px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center gap-2 font-semibold">
                        <i class="fas fa-edit"></i>
                        <span>Chỉnh sửa</span>
                        <div class="absolute -inset-1 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl blur opacity-30 group-hover:opacity-50 transition-opacity -z-10"></div>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50 rounded-xl p-5 border border-gray-200 dark:border-slate-600">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-white dark:bg-slate-700 rounded-lg flex items-center justify-center">
                                @if ($roleData)
                                    <i class="fa-solid fa-{{ $roleData['icon'] }} text-{{ $roleData['color'] }}-600 dark:text-{{ $roleData['color'] }}-400"></i>
                                @else
                                    <i class="fa-solid fa-user text-gray-400"></i>
                                @endif
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 dark:text-slate-400 font-medium">Chức vụ</div>
                                <div class="font-bold text-xl text-gray-900 dark:text-white">{{ $roleData ? $roleData['label'] : 'Không có' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50 rounded-xl p-5 border border-gray-200 dark:border-slate-600">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-white dark:bg-slate-700 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-{{ $student->llct_number ? 'chalkboard-user text-green-600' : 'xmark text-rose-600' }}"></i>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 dark:text-slate-400 font-medium">Lớp LLCT</div>
                                <div class="font-bold text-xl text-gray-900 dark:text-white">{{ $student->llct_number ?: 'Chưa học' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50 rounded-xl p-5 border border-gray-200 dark:border-slate-600">
                        <div class="flex items-center gap-3 mb-2">
                            @php $isPaid = $student->pioneer_due && $student->pioneer_due->status !== 0; @endphp
                            <div class="w-10 h-10 bg-{{ $isPaid ? 'green' : 'red' }}-100 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-star text-{{ $isPaid ? 'green' : 'red' }}-600"></i>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 dark:text-slate-400 font-medium">Đoàn phí</div>
                                <div class="font-bold text-xl text-{{ $isPaid ? 'green' : 'red' }}-600">
                                    {{ $isPaid ? 'Đã đóng' : 'Chưa đóng' }}
                                </div>
                            </div>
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
                            <i class="fa-solid fa-clock-rotate-left text-indigo-600 dark:text-indigo-400 text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Lịch sử hoạt động</h2>
                            <p class="text-sm text-gray-500 dark:text-slate-400 mt-0.5">Danh sách các hoạt động đã tham gia</p>
                        </div>
                    </div>
                    @if ($attendances->isNotEmpty())
                        <div class="hidden sm:flex items-center gap-2 px-4 py-2 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg">
                            <span class="text-sm font-semibold text-indigo-700 dark:text-indigo-300">{{ $attendances->total() }} hoạt động</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-slate-700/80 dark:to-slate-800/80 border-b-2 border-gray-200 dark:border-slate-600 text-xs font-bold uppercase text-gray-700 dark:text-slate-300">
                        <tr>
                            <th class="px-6 py-4 text-left">Tên hoạt động</th>
                            <th class="px-6 py-4 text-center">Điểm</th>
                            <th class="px-6 py-4 text-left">Thời gian điểm danh</th>
                            <th class="px-6 py-4 text-center">Vị trí</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                        @php $total_point = 0; @endphp

                        {{-- Chức vụ --}}
                        @if ($student->student_roles)
                            @php $total_point += $student->student_roles->role->point ?? 0; @endphp
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-700/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-amber-500 to-orange-600 rounded-xl flex items-center justify-center shadow-md text-white font-bold text-sm">#</div>
                                        <div>
                                            <div class="font-semibold text-gray-900 dark:text-white">Điểm chức vụ</div>
                                            <div class="text-xs text-gray-500 dark:text-slate-400">{{ $student->student_roles->role->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-100 text-amber-700 rounded-xl text-sm font-bold">
                                        +{{ $student->student_roles->role->point ?? 0 }}
                                    </span>
                                </td>
                                <td colspan="2"></td>
                            </tr>
                        @endif

                        {{-- Hoạt động --}}
                        @forelse ($attendances as $index => $row)
                            @php
                                $p = $row->activity->point ?? 0;
                                // Logic: nếu trạng thái điểm danh là 1 thì cộng, 0 thì trừ (tùy logic hệ thống bạn)
                                $points = $row->status ? $p : -$p;
                                $total_point += $points;
                            @endphp
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-700/30 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-md text-white font-bold text-sm">
                                            {{ $index + 1 }}
                                        </div>
                                        <div class="font-semibold text-gray-900 dark:text-white">{{ $row->activity->activity_name ?? 'N/A' }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center gap-1.5 px-4 py-2 bg-green-100 text-green-700 rounded-xl text-sm font-bold">
                                        {{ $points > 0 ? '+' : '' }}{{ $points }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-xs text-gray-700 dark:text-slate-300 font-medium">
                                        {{ optional($row->created_at)->format('H:i:s d/m/Y') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if ($row->location)
                                        <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded-lg font-semibold">{{ $row->location }}</span>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="p-16 text-center text-gray-500">Chưa có hoạt động nào</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-gray-50 dark:bg-slate-700/80 font-bold">
                        <tr>
                            <td class="px-6 py-4 uppercase text-xs tracking-wider">Tổng điểm tích lũy</td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-6 py-2 bg-indigo-600 text-white rounded-xl shadow-lg">
                                    {{-- THAY ĐỔI: Bỏ (int) để hiện số thập phân --}}
                                    {{ $total_point }}
                                </span>
                            </td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if ($attendances->hasPages())
                <div class="p-6 border-t border-gray-200 dark:border-slate-700">{{ $attendances->links() }}</div>
            @endif
        </div>
    </div>
</x-layout-admin>