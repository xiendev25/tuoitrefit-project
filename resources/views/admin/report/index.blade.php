<x-layout-admin>
    <x-slot:title>Báo cáo tổng quan</x-slot:title>

    <div class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl shadow border dark:border-slate-700">
                <p class="text-sm text-gray-500 dark:text-slate-400">Tổng Sinh viên</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($totalStudents) }}</p>
            </div>
            <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl shadow border dark:border-slate-700">
                <p class="text-sm text-gray-500 dark:text-slate-400">Tổng Hoạt động</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($totalActivities) }}</p>
            </div>
            <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl shadow border dark:border-slate-700">
                <p class="text-sm text-gray-500 dark:text-slate-400">Tổng lượt Điểm danh</p>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($totalAttendances) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 p-6 bg-white dark:bg-slate-800 rounded-2xl shadow border dark:border-slate-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Điểm danh 30 ngày gần nhất</h3>
                <canvas id="chartDaily"></canvas>
            </div>
            <div class="p-6 bg-white dark:bg-slate-800 rounded-2xl shadow border dark:border-slate-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Top 5 Sinh viên</h3>
                <ul class="space-y-3">
                    @foreach ($topStudents as $s)
                        <li class="flex justify-between">
                            <div>
                                <div class="font-semibold text-gray-900 dark:text-white">
                                    {{ $s['full_name'] ?: $s['student_code'] }}</div>
                                <div class="text-xs text-gray-500">{{ $s['student_code'] }} • {{ $s['class'] }}</div>
                            </div>
                            <div class="text-indigo-600 dark:text-indigo-400 font-bold">{{ $s['count'] }}</div>
                        </li>
                    @endforeach
                </ul>

                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mt-6 mb-3">Top 5 Hoạt động</h3>
                <ul class="space-y-2">
                    @foreach ($topActivities as $a)
                        <li class="flex justify-between">
                            <span class="text-sm">{{ $a['activity_name'] }}</span>
                            <span class="font-semibold">{{ $a['count'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <x-slot:footer>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('chartDaily').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($dateSeries),
                    datasets: [{
                        label: 'Lượt điểm danh',
                        data: @json($dailyCounts),
                        fill: false,
                        borderWidth: 2,
                        tension: .25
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
