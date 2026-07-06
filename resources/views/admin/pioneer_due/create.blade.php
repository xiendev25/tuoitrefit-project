<x-layout-admin>
    <x-slot:title>Nhập tay Đoàn phí</x-slot:title>

    <div class="max-w-[1400px] mx-auto space-y-8">
        <!-- Header Section -->
        <div
            class="relative overflow-hidden bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600 rounded-2xl shadow-2xl">
            <div class="absolute inset-0 bg-black/10"></div>
            <div class="absolute -right-16 -top-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>

            <div class="relative p-8 md:p-12">
                <div class="flex items-center justify-between flex-wrap gap-6">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold text-white mb-2 flex items-center gap-3">
                            <i class="fa-solid fa-hand-holding-dollar"></i>
                            Nhập tay Đoàn phí
                        </h1>
                        <p class="text-emerald-100 text-lg">Thêm thông tin đoàn phí cho sinh viên</p>
                    </div>
                    <a href="{{ route('admin.pioneerDue.index') }}"
                        class="px-5 py-3 bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white rounded-xl font-semibold transition-all flex items-center gap-2">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span class="hidden sm:inline">Quay lại</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Form -->
            <div
                class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                <div
                    class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-emerald-50 to-teal-50 dark:from-emerald-900/10 dark:to-teal-900/10">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white flex items-center gap-3">
                        <i class="fa-solid fa-edit text-emerald-600 dark:text-emerald-400"></i>
                        Thông tin đoàn phí
                    </h2>
                </div>

                <form action="{{ route('admin.pioneerDue.store') }}" method="POST" class="p-8 space-y-6">
                    @csrf

                    <!-- MSSV -->
                    <div class="group">
                        <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                            <i class="fa-solid fa-id-card mr-1 text-emerald-600"></i>
                            Mã số sinh viên <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" name="student_code" value="{{ old('student_code') }}" required
                                maxlength="10"
                                class="w-full h-12 px-4 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all text-gray-900 dark:text-white"
                                placeholder="Nhập mã số sinh viên">
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400">
                                <i class="fa-solid fa-user"></i>
                            </div>
                        </div>
                        @error('student_code')
                            <div class="mt-1 flex items-center gap-1 text-xs text-red-600 dark:text-red-400">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- Năm & Tổng tiền -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="group">
                            <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                <i class="fa-solid fa-calendar mr-1 text-blue-600"></i>
                                Năm <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="year" value="{{ old('year', $currentYear ?? date('Y')) }}"
                                required
                                class="w-full h-12 px-4 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-gray-900 dark:text-white"
                                placeholder="2025">
                            @error('year')
                                <div class="mt-1 flex items-center gap-1 text-xs text-red-600 dark:text-red-400">
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        <div class="group">
                            <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                <i class="fa-solid fa-coins mr-1 text-amber-600"></i>
                                Tổng tiền đóng
                            </label>
                            <div class="relative">
                                <input type="text" id="amountDisplay"
                                    class="w-full h-12 px-4 pr-12 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 transition-all text-gray-900 dark:text-white"
                                    value="0" readonly>
                                <input type="hidden" id="amount" name="amount" value="{{ old('amount', 0) }}">
                                <span
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm font-medium">đ</span>
                            </div>
                            @error('amount')
                                <div class="mt-1 flex items-center gap-1 text-xs text-red-600 dark:text-red-400">
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Checkboxes -->
                    <div
                        class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 border-2 border-indigo-200 dark:border-indigo-800 rounded-xl p-5">
                        <h4 class="font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-check-double text-indigo-600 dark:text-indigo-400"></i>
                            Các loại phí (cần đủ 3 mục để tính "Đã đóng")
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <label
                                class="flex items-center gap-3 p-3 bg-white dark:bg-slate-800 rounded-lg border-2 border-gray-200 dark:border-slate-700 hover:border-emerald-500 dark:hover:border-emerald-500 cursor-pointer transition-all group">
                                <input type="checkbox" name="dp" value="1"
                                    class="w-5 h-5 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                                    @checked(old('dp'))>
                                <span
                                    class="text-gray-900 dark:text-white font-medium group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">Đoàn
                                    phí</span>
                            </label>
                            <label
                                class="flex items-center gap-3 p-3 bg-white dark:bg-slate-800 rounded-lg border-2 border-gray-200 dark:border-slate-700 hover:border-blue-500 dark:hover:border-blue-500 cursor-pointer transition-all group">
                                <input type="checkbox" name="hp" value="1"
                                    class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                    @checked(old('hp'))>
                                <span
                                    class="text-gray-900 dark:text-white font-medium group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">Hội
                                    phí</span>
                            </label>
                            <label
                                class="flex items-center gap-3 p-3 bg-white dark:bg-slate-800 rounded-lg border-2 border-gray-200 dark:border-slate-700 hover:border-purple-500 dark:hover:border-purple-500 cursor-pointer transition-all group">
                                <input type="checkbox" name="pctn" value="1"
                                    class="w-5 h-5 rounded border-gray-300 text-purple-600 focus:ring-purple-500"
                                    @checked(old('pctn'))>
                                <span
                                    class="text-gray-900 dark:text-white font-medium group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors">Phí
                                    CT Thanh niên</span>
                            </label>
                        </div>
                    </div>

                    <!-- Ghi chú -->
                    <div class="group">
                        <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                            <i class="fa-solid fa-note-sticky mr-1 text-gray-600"></i>
                            Ghi chú
                        </label>
                        <textarea name="note" rows="4"
                            class="w-full px-4 py-3 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-gray-500 focus:ring-4 focus:ring-gray-500/10 transition-all text-gray-900 dark:text-white resize-none"
                            placeholder="Nhập ghi chú (nếu có)...">{{ old('note') }}</textarea>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-slate-700">
                        <a href="{{ route('admin.pioneerDue.index') }}"
                            class="px-6 py-3 bg-gray-200 dark:bg-slate-700 hover:bg-gray-300 dark:hover:bg-slate-600 text-gray-800 dark:text-white rounded-xl font-semibold transition-all flex items-center gap-2">
                            <i class="fa-solid fa-xmark"></i>
                            <span>Hủy</span>
                        </a>

                        <button type="submit"
                            class="group px-8 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white rounded-xl shadow-lg hover:shadow-xl font-semibold transition-all transform hover:scale-105 flex items-center gap-2">
                            <i class="fa-solid fa-save group-hover:animate-bounce"></i>
                            <span>Lưu thông tin</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Sidebar Info -->
            <div class="space-y-6">
                <!-- Help Guide -->
                <div
                    class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                    <div
                        class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-cyan-50 to-blue-50 dark:from-cyan-900/10 dark:to-blue-900/10">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-circle-info text-cyan-600 dark:text-cyan-400"></i>
                            Hướng dẫn
                        </h3>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-3 text-sm text-gray-700 dark:text-slate-300">
                            <li class="flex items-start gap-3"><i
                                    class="fa-solid fa-check-circle text-emerald-600 mt-0.5"></i><span>Nhập đầy đủ
                                    <strong>MSSV</strong> của sinh viên</span></li>
                            <li class="flex items-start gap-3"><i
                                    class="fa-solid fa-check-circle text-emerald-600 mt-0.5"></i><span>Chọn
                                    <strong>năm</strong> đóng phí</span></li>
                            <li class="flex items-start gap-3"><i
                                    class="fa-solid fa-check-circle text-emerald-600 mt-0.5"></i><span>Tổng tiền sẽ
                                    <strong>tự tính</strong> theo 3 checkbox</span></li>
                            <li class="flex items-start gap-3"><i
                                    class="fa-solid fa-check-circle text-emerald-600 mt-0.5"></i><span>Tích <strong>đủ
                                        3 loại phí</strong> để tính "Đã đóng"</span></li>
                        </ul>
                    </div>
                </div>

                <!-- Status Info -->
                <div
                    class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                    <div
                        class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/10 dark:to-orange-900/10">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-lightbulb text-amber-600 dark:text-amber-400"></i>
                            Nguyên tắc
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4 text-sm">
                            <div
                                class="p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                                <div class="flex items-center gap-2 mb-2">
                                    <i class="fa-solid fa-circle-check text-green-600"></i>
                                    <strong class="text-gray-900 dark:text-white">Đã đóng</strong>
                                </div>
                                <p class="text-gray-700 dark:text-slate-300">Khi tích đủ 3 loại: Đoàn phí, Hội phí, Phí
                                    CT Thanh niên</p>
                            </div>
                            <div
                                class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
                                <div class="flex items-center gap-2 mb-2">
                                    <i class="fa-solid fa-exclamation-circle text-amber-600"></i>
                                    <strong class="text-gray-900 dark:text-white">Chưa đủ</strong>
                                </div>
                                <p class="text-gray-700 dark:text-slate-300">Khi chưa tích đủ 3 loại phí bắt buộc</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div
                    class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                    <div
                        class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-purple-50 to-pink-50 dark:from-purple-900/10 dark:to-pink-900/10">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-bolt text-purple-600 dark:text-purple-400"></i>
                            Thao tác khác
                        </h3>
                    </div>
                    <div class="p-6 space-y-3">
                        <a href="{{ route('admin.pioneerDue.importForm') }}"
                            class="group flex items-center justify-between p-4 bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-blue-900/20 dark:to-cyan-900/20 hover:from-blue-100 hover:to-cyan-100 dark:hover:from-blue-900/30 dark:hover:to-cyan-900/30 border-2 border-blue-200 dark:border-blue-800 rounded-xl transition-all">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-gradient-to-br from-blue-600 to-cyan-600 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-file-import text-white"></i>
                                </div>
                                <span class="font-semibold text-gray-900 dark:text-white">Import Excel</span>
                            </div>
                            <i
                                class="fa-solid fa-arrow-right text-gray-400 group-hover:text-blue-600 group-hover:translate-x-1 transition-all"></i>
                        </a>

                        <a href="{{ route('admin.pioneerDue.index') }}"
                            class="group flex items-center justify-between p-4 bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 hover:from-indigo-100 hover:to-purple-100 dark:hover:from-indigo-900/30 dark:hover:to-purple-900/30 border-2 border-indigo-200 dark:border-indigo-800 rounded-xl transition-all">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-list text-white"></i>
                                </div>
                                <span class="font-semibold text-gray-900 dark:text-white">Danh sách</span>
                            </div>
                            <i
                                class="fa-solid fa-arrow-right text-gray-400 group-hover:text-indigo-600 group-hover:translate-x-1 transition-all"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-slot:footer>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const dpPrice = {{ $config->youth_union_fee ?? 0 }};
                const hpPrice = {{ $config->student_association_fee ?? 0 }};
                const pctnPrice = {{ $config->youth_project_fee ?? 0 }};

                const $dp = document.querySelector('input[name="dp"]');
                const $hp = document.querySelector('input[name="hp"]');
                const $pctn = document.querySelector('input[name="pctn"]');
                const $note = document.querySelector('textarea[name="note"]');

                const $amountHidden = document.getElementById('amount');
                const $amountDisplay = document.getElementById('amountDisplay');

                function formatVND(n) {
                    try {
                        return Number(n || 0).toLocaleString('vi-VN');
                    } catch {
                        return String(n || 0);
                    }
                }

                function calcTotal() {
                    let total = 0;
                    if ($dp?.checked) total += dpPrice;
                    if ($hp?.checked) total += hpPrice;
                    if ($pctn?.checked) total += pctnPrice;

                    if ($amountHidden) $amountHidden.value = total;
                    if ($amountDisplay) $amountDisplay.value = formatVND(total);
                }

                function updateNote() {
                    let notes = [];
                    if ($dp && !$dp.checked) {
                        notes.push("ĐP");
                    }
                    if ($hp && !$hp.checked) {
                        notes.push("HP");
                    }
                    if ($pctn && !$pctn.checked) {
                        notes.push("PCTTN");
                    }

                    if ($note) {
                        if (notes.length > 0) {
                            $note.value = "Chưa đóng: " + notes.join(',');
                        } else {
                            $note.value = "";
                        }
                    }
                }

                [$dp, $hp, $pctn].forEach(el => el && el.addEventListener('change', () => {
                    calcTotal();
                    updateNote();
                }));

                calcTotal();
            });
        </script>
    </x-slot:footer>
</x-layout-admin>
