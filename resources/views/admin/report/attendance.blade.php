<x-layout-admin>
    <x-slot:title>Báo cáo: Điểm danh</x-slot:title>

    <div class="space-y-6">
        <div class="bg-white dark:bg-slate-800 shadow-xl rounded-2xl border border-gray-200 dark:border-slate-700">
            <div class="p-6 border-b border-gray-200 dark:border-slate-700">
                <h3 class="text-xl font-bold text-gray-800 dark:text-white">Thống kê theo thời gian</h3>
                <form action="{{ route('admin.reports.attendances') }}" method="GET"
                    class="mt-4 grid grid-cols-1 md:grid-cols-6 gap-3">
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                        class="px-3 py-2 rounded-lg border dark:bg-slate-700 dark:border-slate-600">
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                        class="px-3 py-2 rounded-lg border dark:bg-slate-700 dark:border-slate-600">
                    <select name="activity_id"
                        class="px-3 py-2 rounded-lg border dark:bg-slate-700 dark:border-slate-600">
                        <option value="">Tất cả hoạt động</option>
                        @foreach ($activities as $a)
                            <option value="{{ $a->id }}" {{ request('activity_id') == $a->id ? 'selected' : '' }}>
                                {{ $a->activity_name }}</option>
                        @endforeach
                    </select>
                    <select name="khoa" class="px-3 py-2 rounded-lg border dark:bg-slate-700 dark:border-slate-600">
                        <option value="">Tất cả khoá</option>
                        @foreach ($khoas as $k)
                            <option value="{{ $k }}" {{ request('khoa') == $k ? 'selected' : '' }}>Khóa
                                {{ $k }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="class" value="{{ request('class') }}" placeholder="Lớp chứa…"
                        class="px-3 py-2 rounded-lg border dark:bg-slate-700 dark:border-slate-600">
                    <div class="flex gap-3">
                        <button class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg">Lọc</button>
                        <form action="{{ route('admin.reports.attendances.export') }}" method="POST">
                            @csrf
                            <input type="hidden" name="date_from" value="{{ request('date_from') }}">
                            <input type="hidden" name="date_to" value="{{ request('date_to') }}">
                            <input type="hidden" name="activity_id" value="{{ request('activity_id') }}">
                            <input type="hidden" name="khoa" value="{{ request('khoa') }}">
                            <input type="hidden" name="class" value="{{ request('class') }}">
                            <button class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg">Xuất
                                CSV</button>
                        </form>
                    </div>
                </form>
            </div>
            <div class="p-6">
                <canvas id="chartAtt"></canvas>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-800 shadow-xl rounded-2xl border border-gray-200 dark:border-slate-700">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-xs uppercase text-gray-500 dark:text-slate-400 bg-gray-50 dark:bg-slate-700/50">
                        <tr>
                            <th class="px-6 py-3 text-left">Thời gian</th>
                            <th class="px-6 py-3">MSSV</th>
                            <th class="px-6 py-3">Họ tên</th>
                            <th class="px-6 py-3">Lớp</th>
                            <th class="px-6 py-3">Hoạt động</th>
                            <th class="px-6 py-3">Điểm</th>
                            <th class="px-6 py-3">Địa điểm</th>
                            <th class="px-6 py-3 text-center">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                        @foreach ($attendances as $r)
                            <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/50">
                                <td class="px-6 py-3">{{ $r->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-6 py-3">{{ $r->student->student_code ?? $r->student_code }}</td>
                                <td class="px-6 py-3">{{ $r->student->full_name ?? '' }}</td>
                                <td class="px-6 py-3">{{ $r->student->class ?? '' }}</td>
                                <td class="px-6 py-3">{{ $r->activity->activity_name ?? '' }}</td>
                                <td class="px-6 py-3">{{ isset($r->activity) ? (int) $r->activity->point : 0 }}</td>
                                <td class="px-6 py-3">{{ $r->location }}</td>
                                <td class="px-6 py-3 text-center">
                                    <span
                                        class="px-2 py-1 text-xs rounded-full {{ $r->status ? 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-300' : 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-300' }}">
                                        {{ $r->status ? 'Đạt' : 'Không đạt' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="p-4">{{ $attendances->links() }}</div>
            </div>
        </div>
    </div>

    <x-slot:footer>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('chartAtt').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($labels),
                    datasets: [{
                        label: 'Lượt điểm danh',
                        data: @json($values),
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        </script>
    </x-slot:footer>
</x-layout-admin>
