<x-layout-admin>
    <x-slot:title>Báo cáo: Sinh viên</x-slot:title>

    <div class="bg-white dark:bg-slate-800 shadow-xl rounded-2xl border border-gray-200 dark:border-slate-700">
        <div class="p-6 border-b border-gray-200 dark:border-slate-700">
            <h3 class="text-xl font-bold text-gray-800 dark:text-white">Sinh viên theo điểm & lượt điểm danh</h3>
            <form action="{{ route('admin.reports.students') }}" method="GET"
                class="mt-4 grid grid-cols-1 md:grid-cols-5 gap-3">
                <select name="khoa" class="px-3 py-2 rounded-lg border dark:bg-slate-700 dark:border-slate-600">
                    <option value="">Tất cả khoá</option>
                    @foreach ($khoas as $k)
                        <option value="{{ $k }}" {{ request('khoa') == $k ? 'selected' : '' }}>Khóa
                            {{ $k }}</option>
                    @endforeach
                </select>
                <input type="text" name="class" value="{{ request('class') }}" placeholder="Lớp chứa..."
                    class="px-3 py-2 rounded-lg border dark:bg-slate-700 dark:border-slate-600">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm MSSV, tên..."
                    class="px-3 py-2 rounded-lg border dark:bg-slate-700 dark:border-slate-600">
                <select name="sort" class="px-3 py-2 rounded-lg border dark:bg-slate-700 dark:border-slate-600">
                    <option value="total" {{ $sort == 'total' ? 'selected' : '' }}>Sắp xếp: Tổng điểm</option>
                    <option value="role" {{ $sort == 'role' ? 'selected' : '' }}>Điểm chức vụ</option>
                    <option value="activity" {{ $sort == 'activity' ? 'selected' : '' }}>Điểm hoạt động</option>
                    <option value="att" {{ $sort == 'att' ? 'selected' : '' }}>Lượt điểm danh</option>
                </select>
                <select name="dir" class="px-3 py-2 rounded-lg border dark:bg-slate-700 dark:border-slate-600">
                    <option value="desc" {{ $dir == 'desc' ? 'selected' : '' }}>Giảm dần</option>
                    <option value="asc" {{ $dir == 'asc' ? 'selected' : '' }}>Tăng dần</option>
                </select>
                <div class="md:col-span-5 flex gap-3">
                    <button class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg">Lọc</button>
                    <form action="{{ route('admin.reports.students.export') }}" method="POST">
                        @csrf
                        <input type="hidden" name="khoa" value="{{ request('khoa') }}">
                        <input type="hidden" name="class" value="{{ request('class') }}">
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        <button class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg">
                            Xuất CSV
                        </button>
                    </form>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-xs uppercase text-gray-500 dark:text-slate-400 bg-gray-50 dark:bg-slate-700/50">
                    <tr>
                        <th class="px-6 py-3 text-left">Sinh viên</th>
                        <th class="px-6 py-3">Lớp</th>
                        <th class="px-6 py-3">Chức vụ</th>
                        <th class="px-6 py-3 text-right">Điểm CV</th>
                        <th class="px-6 py-3 text-right">Điểm HĐ</th>
                        <th class="px-6 py-3 text-right">Tổng</th>
                        <th class="px-6 py-3 text-right">Lượt DD</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                    @foreach ($students as $s)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/50">
                            <td class="px-6 py-3">
                                <div class="font-semibold text-gray-900 dark:text-white">{{ $s->full_name }}</div>
                                <div class="text-xs text-gray-500">{{ $s->student_code }}</div>
                            </td>
                            <td class="px-6 py-3 text-center">{{ $s->class }}</td>
                            <td class="px-6 py-3 text-xs">{{ $s->role }}</td>
                            <td class="px-6 py-3 text-right">{{ $s->role_points }}</td>
                            <td class="px-6 py-3 text-right">{{ $s->activity_points }}</td>
                            <td class="px-6 py-3 text-right font-semibold">{{ $s->total_points }}</td>
                            <td class="px-6 py-3 text-right">{{ $s->attendances_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-4">{{ $students->links() }}</div>
        </div>
    </div>
</x-layout-admin>
