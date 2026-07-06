<x-layout-admin>
    <x-slot:title>Báo cáo: Hoạt động</x-slot:title>

    <div class="bg-white dark:bg-slate-800 shadow-xl rounded-2xl border border-gray-200 dark:border-slate-700">
        <div class="p-6 border-b border-gray-200 dark:border-slate-700">
            <h3 class="text-xl font-bold text-gray-800 dark:text-white">Tham gia theo hoạt động</h3>
            <form action="{{ route('admin.reports.activities') }}" method="GET"
                class="mt-4 grid grid-cols-1 md:grid-cols-5 gap-3">
                <select name="status" class="px-3 py-2 rounded-lg border dark:bg-slate-700 dark:border-slate-600">
                    <option value="">Tất cả trạng thái</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Hoạt động</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Tạm ẩn</option>
                </select>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm tên/mô tả…"
                    class="px-3 py-2 rounded-lg border dark:bg-slate-700 dark:border-slate-600">
                <select name="sort" class="px-3 py-2 rounded-lg border dark:bg-slate-700 dark:border-slate-600">
                    <option value="participants" {{ request('sort', 'participants') == 'participants' ? 'selected' : '' }}>Số
                        tham gia</option>
                    <option value="recent" {{ request('sort') == 'recent' ? 'selected' : '' }}>Gần nhất</option>
                    <option value="point" {{ request('sort') == 'point' ? 'selected' : '' }}>Điểm</option>
                </select>
                <select name="dir" class="px-3 py-2 rounded-lg border dark:bg-slate-700 dark:border-slate-600">
                    <option value="desc" {{ request('dir', 'desc') == 'desc' ? 'selected' : '' }}>Giảm dần</option>
                    <option value="asc" {{ request('dir') == 'asc' ? 'selected' : '' }}>Tăng dần</option>
                </select>
                <div class="flex gap-3">
                    <button class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg">Lọc</button>
                    <form action="{{ route('admin.reports.activities.export') }}" method="POST">
                        @csrf
                        <input type="hidden" name="status" value="{{ request('status') }}">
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
                        <th class="px-6 py-3 text-left">Hoạt động</th>
                        <th class="px-6 py-3 text-left">Mô tả</th>
                        <th class="px-6 py-3 text-center">Điểm</th>
                        <th class="px-6 py-3 text-center">Trạng thái</th>
                        <th class="px-6 py-3 text-right">Số tham gia</th>
                        <th class="px-6 py-3 text-right">Gần nhất</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-700">
                    @foreach ($activities as $a)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700/50">
                            <td class="px-6 py-3 font-semibold text-gray-900 dark:text-white">{{ $a->activity_name }}
                            </td>
                            <td class="px-6 py-3">{{ $a->description }}</td>
                            <td class="px-6 py-3 text-center">{{ $a->point }}</td>
                            <td class="px-6 py-3 text-center">
                                <span
                                    class="px-2 py-1 text-xs rounded-full {{ $a->status ? 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-300' : 'bg-gray-200 text-gray-700 dark:bg-slate-600 dark:text-slate-200' }}">
                                    {{ $a->status ? 'Hoạt động' : 'Tạm ẩn' }}
                                </span>
                            </td>
                            <td class="px-6 py-3 text-right font-semibold">{{ $a->participants }}</td>
                            <td class="px-6 py-3 text-right">
                                {{ $a->last_checkin ? \Carbon\Carbon::parse($a->last_checkin)->format('d/m/Y H:i') : '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-4">{{ $activities->links() }}</div>
        </div>
    </div>
</x-layout-admin>
