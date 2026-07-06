<x-layout-admin>
    <x-slot:title>Chi tiết: {{ $activity->activity_name }}</x-slot:title>

    <div class="max-w-7xl mx-auto space-y-6">

        @php
            $point = (int) $activity->point;
            $status = $activity->status;
            $statusText = $status ? 'Đang mở' : 'Đóng';
            $statusColor = $status ? 'blue' : 'gray';
            $statusIcon = $status ? 'check-circle' : 'times-circle';
        @endphp

        <div>
            <a href="{{ route('admin.activity.index') }}"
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
                    <div
                        class="h-32 w-32 rounded-2xl flex items-center justify-center font-bold text-5xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white shadow-2xl border-4 border-white dark:border-slate-800 flex-shrink-0">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>

                    <div class="flex-grow">
                        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-2">
                            {{ $activity->activity_name }}</h1>
                        <p class="text-gray-600 dark:text-slate-300">{{ $activity->description ?: 'Không có mô tả.' }}
                        </p>
                    </div>

                    <a href="{{ route('admin.activity.edit', $activity->id) }}"
                        class="group relative px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center gap-2 font-semibold flex-shrink-0">
                        <i class="fas fa-edit"></i>
                        <span>Chỉnh sửa</span>
                        <div
                            class="absolute -inset-1 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl blur opacity-30 group-hover:opacity-50 transition-opacity -z-10">
                        </div>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <div
                        class="bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/20 dark:to-emerald-900/20 rounded-xl p-5 border-2 border-green-200 dark:border-green-800">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 bg-green-100 dark:bg-green-900/50 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-star text-green-600 dark:text-green-400"></i>
                            </div>
                            <div>
                                <div class="text-xs text-green-600 dark:text-green-400 font-medium">Điểm hoạt động</div>
                                <div class="font-bold text-3xl text-green-600 dark:text-green-400">
                                    {{ number_format($activity->point, 1) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50 rounded-xl p-5 border border-gray-200 dark:border-slate-600">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 bg-white dark:bg-slate-700 rounded-lg flex items-center justify-center">
                                <i
                                    class="fa-solid fa-{{ $statusIcon }} text-{{ $statusColor }}-600 dark:text-{{ $statusColor }}-400"></i>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 dark:text-slate-400 font-medium">Trạng thái</div>
                                <div class="font-bold text-gray-900 dark:text-white">
                                    {{ $statusText }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50 rounded-xl p-5 border border-gray-200 dark:border-slate-600">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 bg-white dark:bg-slate-700 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-users text-indigo-600 dark:text-indigo-400"></i>
                            </div>
                            <div>
                                <div class="text-xs text-gray-500 dark:text-slate-400 font-medium">Người tham gia</div>
                                <div class="font-bold text-3xl text-indigo-600 dark:text-indigo-400">
                                    {{ $participantCount }}
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- CARD DANH SÁCH ĐIỂM DANH --}}
        <div
            class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <div
                class="p-6 md:p-8 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/30 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-list-check text-indigo-600 dark:text-indigo-400 text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white">Danh sách điểm danh</h2>
                            <p class="text-sm text-gray-500 dark:text-slate-400 mt-0.5">
                                Sinh viên đã tham gia hoạt động này
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        @if ($attendances->isNotEmpty())
                            <a href="{{ route('admin.activity.export', $activity->id) }}"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                                <i class="fa-solid fa-file-excel"></i>
                                <span>Xuất Excel</span>
                            </a>

                            <div
                                class="hidden sm:flex items-center gap-2 px-4 py-2 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg">
                                <i class="fa-solid fa-users text-indigo-600 dark:text-indigo-400"></i>
                                <span class="text-sm font-semibold text-indigo-700 dark:text-indigo-300">
                                    {{ $attendances->total() }} lượt
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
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
                            <th class="px-6 py-4 text-left">
                                <div
                                    class="flex items-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-map-marker-alt text-purple-600 dark:text-purple-400"></i>
                                    Vị trí
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left">
                                <div
                                    class="flex items-center gap-2 font-bold text-gray-700 dark:text-slate-300 uppercase text-xs tracking-wider">
                                    <i class="fa-solid fa-clock text-amber-600 dark:text-amber-400"></i>
                                    Thời gian
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                        @forelse ($attendances as $index => $row)
                            <tr
                                class="hover:bg-gradient-to-r hover:from-indigo-50/50 hover:to-purple-50/50 dark:hover:from-indigo-900/10 dark:hover:to-purple-900/10 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-md flex-shrink-0">
                                            <span
                                                class="text-white font-bold text-sm">{{ $attendances->firstItem() + $index }}</span>
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900 dark:text-white">
                                                {{ $row->student->full_name ?? 'N/A' }}</div>
                                            <div class="text-xs text-gray-500 dark:text-slate-400">Lớp:
                                                {{ $row->student->class ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-lg text-xs font-semibold">
                                        <i class="fa-solid fa-hashtag text-[10px]"></i>
                                        {{ $row->student_code }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    @php $loc = $row->location; @endphp
                                    @if ($loc && strpos($loc, ',') !== false)
                                        <a href="https://maps.google.com/?q={{ $loc }}" target="_blank"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 rounded-lg text-xs font-semibold hover:bg-purple-200 dark:hover:bg-purple-900/50">
                                            <i class="fa-solid fa-location-dot text-[10px]"></i>
                                            <span>{{ $loc }}</span>
                                        </a>
                                    @else
                                        <span
                                            class="text-gray-400 dark:text-slate-500 text-xs">{{ $loc ?: '—' }}</span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="text-gray-700 dark:text-slate-300 text-xs font-medium">
                                        {{ optional($row->created_at)->format('H:i:s') }}
                                    </div>
                                    <div class="text-gray-500 dark:text-slate-400 text-xs">
                                        {{ optional($row->created_at)->format('d/m/Y') }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-16 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-24 h-24 bg-gray-100 dark:bg-slate-700 rounded-full flex items-center justify-center mb-4">
                                            <i
                                                class="fa-solid fa-user-xmark text-4xl text-gray-400 dark:text-slate-500"></i>
                                        </div>
                                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">Chưa có ai
                                            điểm danh</h3>
                                        <p class="text-gray-500 dark:text-slate-400 text-sm">Chưa có sinh viên nào tham
                                            gia hoạt động này.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($attendances->hasPages())
                <div class="p-6 border-t border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700/50">
                    {{ $attendances->links() }}
                </div>
            @endif
        </div>

        {{-- CARD NHÓM THEO THIẾT BỊ / IP / USER AGENT --}}
        @if(isset($deviceGroups) && $deviceGroups->count())
            <div
                class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                <div
                    class="p-6 md:p-8 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-slate-50 to-slate-100 dark:from-slate-700/60 dark:to-slate-800/60">
                    <div class="flex items-center justify-between gap-4 flex-wrap">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-12 h-12 bg-amber-100 dark:bg-amber-900/40 rounded-xl flex items-center justify-center">
                                <i class="fa-solid fa-fingerprint text-amber-600 dark:text-amber-400 text-xl"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                                    Thiết bị / IP sử dụng để điểm danh
                                </h2>
                                <p class="text-sm text-gray-500 dark:text-slate-400 mt-0.5">
                                    Nhóm theo <span class="font-mono text-xs">device_fingerprint + ip_address + user_agent</span>
                                </p>
                            </div>
                        </div>
                        <div class="text-xs sm:text-sm text-gray-500 dark:text-slate-400">
                            Hàng nào có <span class="font-semibold text-amber-600 dark:text-amber-400">Số MSSV &gt; 1</span>
                            là thiết bị được dùng cho nhiều sinh viên.
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs sm:text-sm">
                        <thead
                            class="bg-gradient-to-r from-slate-50 to-slate-100 dark:from-slate-700/80 dark:to-slate-800/80 border-b-2 border-gray-200 dark:border-slate-600">
                            <tr>
                                <th class="px-4 py-3 text-left text-[10px] sm:text-xs font-bold text-gray-700 dark:text-slate-300 uppercase tracking-wider">
                                    #
                                </th>
                                <th class="px-4 py-3 text-left text-[10px] sm:text-xs font-bold text-gray-700 dark:text-slate-300 uppercase tracking-wider">
                                    Device fingerprint
                                </th>
                                <th class="px-4 py-3 text-left text-[10px] sm:text-xs font-bold text-gray-700 dark:text-slate-300 uppercase tracking-wider">
                                    IP
                                </th>
                                <th class="px-4 py-3 text-left text-[10px] sm:text-xs font-bold text-gray-700 dark:text-slate-300 uppercase tracking-wider">
                                    Trình duyệt
                                </th>
                                <th class="px-4 py-3 text-center text-[10px] sm:text-xs font-bold text-gray-700 dark:text-slate-300 uppercase tracking-wider">
                                    Số lượt
                                </th>
                                <th class="px-4 py-3 text-center text-[10px] sm:text-xs font-bold text-gray-700 dark:text-slate-300 uppercase tracking-wider">
                                    Số MSSV
                                </th>
                                <th class="px-4 py-3 text-left text-[10px] sm:text-xs font-bold text-gray-700 dark:text-slate-300 uppercase tracking-wider">
                                    MSSV
                                </th>
                                <th class="px-4 py-3 text-left text-[10px] sm:text-xs font-bold text-gray-700 dark:text-slate-300 uppercase tracking-wider">
                                    Khoảng thời gian
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                            @foreach($deviceGroups as $idx => $group)
                                @php
                                    $isSuspicious = $group->total_students > 1;
                                @endphp
                                <tr class="transition-colors hover:bg-slate-50 dark:hover:bg-slate-800/60
                                    {{ $isSuspicious ? 'bg-amber-50/60 dark:bg-amber-900/20' : '' }}">
                                    <td class="px-4 py-3 align-top">
                                        <span
                                            class="inline-flex items-center justify-center w-6 h-6 rounded-lg bg-slate-100 dark:bg-slate-700 text-[11px] font-semibold text-gray-700 dark:text-slate-200">
                                            {{ $idx + 1 }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="font-mono text-[11px] sm:text-xs break-all">
                                            {{ $group->device_fingerprint }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <span class="text-xs text-gray-700 dark:text-slate-200">
                                            {{ $group->ip_address ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="text-[10px] sm:text-xs text-gray-600 dark:text-slate-300 break-all max-w-xs">
                                            {{ $group->user_agent ?? '—' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 align-top text-center">
                                        <span class="inline-flex items-center justify-center px-2 py-1 rounded-full bg-slate-100 dark:bg-slate-700 text-[11px] font-semibold text-gray-700 dark:text-slate-100">
                                            {{ $group->total_records }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 align-top text-center">
                                        <span class="inline-flex items-center justify-center px-2 py-1 rounded-full
                                            {{ $isSuspicious ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-200' : 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/60 dark:text-emerald-200' }} text-[11px] font-semibold">
                                            {{ $group->total_students }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="text-[11px] sm:text-xs text-gray-700 dark:text-slate-200 break-words max-w-xs">
                                            {{ $group->student_codes ?? '—' }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 align-top">
                                        <div class="text-[11px] sm:text-xs text-gray-700 dark:text-slate-200">
                                            <span class="block">
                                                <span class="font-medium">Từ:</span>
                                                {{ \Carbon\Carbon::parse($group->first_at)->format('H:i d/m/Y') }}
                                            </span>
                                            <span class="block mt-0.5">
                                                <span class="font-medium">Đến:</span>
                                                {{ \Carbon\Carbon::parse($group->last_at)->format('H:i d/m/Y') }}
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</x-layout-admin>
