<x-layout-admin>
    <x-slot:title>Sửa Điểm danh</x-slot:title>

    <div class="bg-white dark:bg-slate-800 shadow-xl rounded-2xl border border-gray-200 dark:border-slate-700">
        <div class="p-6 md:p-8 border-b border-gray-200 dark:border-slate-700">
            <h6 class="text-xl text-gray-800 dark:text-white font-bold">Sửa Điểm danh</h6>
        </div>

        <form action="{{ route('admin.attendance.update', $attendance->id) }}" method="POST" class="p-6 md:p-8">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-2 text-gray-700 dark:text-slate-300">Mã số sinh viên
                            <span class="text-red-500">*</span></label>
                        <input type="text" name="student_code"
                            value="{{ old('student_code', $attendance->student_code) }}" required
                            class="w-full h-12 px-4 rounded-lg bg-gray-100 dark:bg-slate-700/50 border border-gray-300 dark:border-slate-600 focus:ring-2 focus:ring-indigo-500">
                        @error('student_code')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2 text-gray-700 dark:text-slate-300">Hoạt động <span
                                class="text-red-500">*</span></label>
                        <select name="activity_id"
                            class="w-full h-12 px-4 rounded-lg bg-gray-100 dark:bg-slate-700/50 border border-gray-300 dark:border-slate-600 focus:ring-2 focus:ring-indigo-500">
                            @foreach ($activities as $act)
                                <option value="{{ $act->id }}"
                                    {{ old('activity_id', $attendance->activity_id) == $act->id ? 'selected' : '' }}>
                                    {{ $act->activity_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('activity_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2 text-gray-700 dark:text-slate-300">Địa điểm</label>
                    <input type="text" name="location" value="{{ old('location', $attendance->location) }}"
                        class="w-full h-12 px-4 rounded-lg bg-gray-100 dark:bg-slate-700/50 border border-gray-300 dark:border-slate-600 focus:ring-2 focus:ring-indigo-500">
                    @error('location')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2 text-gray-700 dark:text-slate-300">Trạng thái</label>
                    <select name="status"
                        class="w-full h-12 px-4 rounded-lg bg-gray-100 dark:bg-slate-700/50 border border-gray-300 dark:border-slate-600 focus:ring-2 focus:ring-indigo-500">
                        <option value="1" {{ old('status', $attendance->status) ? 'selected' : '' }}>Điểm danh</option>
                        <option value="0" {{ old('status', $attendance->status) ? '' : 'selected' }}>Huỷ</option>
                    </select>
                    @error('status')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-8 border-t border-gray-200 dark:border-slate-700 pt-6">
                <a href="{{ route('admin.attendance.index') }}"
                    class="px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-slate-700 dark:hover:bg-slate-600 text-gray-800 dark:text-white text-sm font-medium rounded-lg">Hủy</a>
                <button type="submit"
                    class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg shadow-md">
                    <i class="fas fa-save mr-2"></i> Cập nhật
                </button>
            </div>
        </form>
    </div>
</x-layout-admin>
