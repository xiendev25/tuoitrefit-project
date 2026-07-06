<x-layout-admin>
    <x-slot:title>Import Excel Đoàn phí</x-slot:title>

    <div class="max-w-[1400px] mx-auto space-y-8">
        <!-- Header Section -->
        <div
            class="relative overflow-hidden bg-gradient-to-r from-blue-600 via-cyan-600 to-teal-600 rounded-2xl shadow-2xl">
            <div class="absolute inset-0 bg-black/10"></div>
            <div class="absolute -right-16 -top-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>

            <div class="relative p-8 md:p-12">
                <div class="flex items-center justify-between flex-wrap gap-6">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold text-white mb-2 flex items-center gap-3">
                            <i class="fa-solid fa-file-excel"></i>
                            Import Excel Đoàn phí
                        </h1>
                        <p class="text-blue-100 text-lg">Upload file Excel để thêm nhiều bản ghi cùng lúc</p>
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
            <!-- Main Upload Form -->
            <div
                class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                <div
                    class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-blue-50 to-cyan-50 dark:from-blue-900/10 dark:to-cyan-900/10">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white flex items-center gap-3">
                        <i class="fa-solid fa-cloud-arrow-up text-blue-600 dark:text-blue-400"></i>
                        Tải lên file Excel
                    </h2>
                </div>

                <form action="{{ route('admin.pioneerDue.importStore') }}" method="POST" enctype="multipart/form-data"
                    class="p-8 space-y-6">
                    @csrf

                    <!-- Năm -->
                    <div class="group">
                        <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                            <i class="fa-solid fa-calendar mr-1 text-blue-600"></i>
                            Năm <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="year" value="{{ old('year', request('year', date('Y'))) }}"
                            required
                            class="w-full h-12 px-4 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-gray-900 dark:text-white"
                            placeholder="2025">
                        <p class="text-xs text-gray-500 dark:text-slate-400 mt-2">
                            <i class="fa-solid fa-info-circle mr-1"></i>
                            Năm áp dụng cho tất cả bản ghi trong file
                        </p>
                        @error('year')
                            <div class="mt-1 flex items-center gap-1 text-xs text-red-600 dark:text-red-400">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- File Upload Area -->
                    <div class="relative">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-3">
                            <i class="fa-solid fa-paperclip mr-1"></i> Chọn file Excel
                        </label>

                        <div class="relative group">
                            <input type="file" name="file" id="file" accept=".xlsx,.xls" required
                                class="block w-full text-sm text-gray-900 dark:text-white
                                   file:mr-4 file:py-3 file:px-6
                                   file:rounded-xl file:border-0
                                   file:text-sm file:font-semibold
                                   file:bg-gradient-to-r file:from-blue-600 file:to-cyan-600
                                   file:text-white
                                   hover:file:from-blue-700 hover:file:to-cyan-700
                                   file:cursor-pointer file:transition-all
                                   cursor-pointer
                                   border-2 border-dashed border-gray-300 dark:border-slate-600
                                   rounded-xl p-4
                                   hover:border-blue-500 dark:hover:border-blue-500
                                   bg-gray-50 dark:bg-slate-700/50
                                   transition-all duration-300
                                   focus:outline-none focus:ring-2 focus:ring-blue-500"
                                onchange="displayFileName(this)" />

                            <div
                                class="absolute inset-0 pointer-events-none flex items-center justify-center opacity-0 group-hover:opacity-10 transition-opacity">
                                <i class="fa-solid fa-file-arrow-up text-8xl text-blue-600"></i>
                            </div>
                        </div>

                        <div id="fileName" class="mt-3 text-sm text-gray-600 dark:text-slate-400 hidden">
                            <i class="fa-solid fa-file-check text-blue-600 mr-1"></i>
                            <span></span>
                        </div>

                        <p class="text-xs text-gray-500 dark:text-slate-400 mt-3 flex items-center gap-2">
                            <i class="fa-solid fa-info-circle text-blue-500"></i>
                            Định dạng hỗ trợ: <strong>.xlsx, .xls</strong> (Excel)
                        </p>
                        @error('file')
                            <div class="mt-1 flex items-center gap-1 text-xs text-red-600 dark:text-red-400">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <!-- File Structure Info -->
                    <div
                        class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 border-2 border-indigo-200 dark:border-indigo-800 rounded-xl p-5">
                        <h4 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-table-columns text-indigo-600 dark:text-indigo-400"></i>
                            Cấu trúc file Excel bắt buộc
                        </h4>
                        <div class="space-y-2 text-sm text-gray-700 dark:text-slate-300">
                            <div class="flex items-center gap-2">
                                <span
                                    class="w-6 h-6 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xs font-bold">1</span>
                                <strong>Cột A:</strong> STT
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="w-6 h-6 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xs font-bold">1</span>
                                <strong>Cột B:</strong> MSSV <em>(bắt buộc)</em>
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="w-6 h-6 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xs font-bold">1</span>
                                <strong>Cột C:</strong> HỌ VÀ TÊN
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="w-6 h-6 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xs font-bold">2</span>
                                <strong>Cột D:</strong> Đoàn phí — điền <code>x</code>
                                nếu có
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="w-6 h-6 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xs font-bold">3</span>
                                <strong>Cột E:</strong> Hội phí — điền <code>x</code>
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="w-6 h-6 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xs font-bold">4</span>
                                <strong>Cột F:</strong> Phí CT Thanh niên — điền <code>x</code>
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="w-6 h-6 bg-indigo-600 text-white rounded-full flex items-center justify-center text-xs font-bold">7</span>
                                <strong>Cột G:</strong> Ghi chú
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-slate-700">
                        <a href="{{ route('admin.pioneerDue.importTemplate') }}"
                            class="group inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white rounded-xl shadow-lg hover:shadow-xl font-semibold transition-all transform hover:scale-105">
                            <i class="fa-solid fa-download group-hover:animate-bounce"></i>
                            <span>Tải file mẫu</span>
                        </a>

                        <button type="submit"
                            class="group inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white rounded-xl shadow-lg hover:shadow-xl font-semibold transition-all transform hover:scale-105">
                            <i class="fa-solid fa-upload group-hover:animate-bounce"></i>
                            <span>Tải lên & Import</span>
                        </button>
                    </div>
                </form>
                @if (session('errorFile'))
                    <div class="px-8 pb-8">
                        <div
                            class="bg-gradient-to-r from-rose-50 to-red-50 dark:from-rose-900/20 dark:to-red-900/20 border-2 border-rose-300 dark:border-rose-700 rounded-xl p-5">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 bg-rose-600 rounded-full flex items-center justify-center">
                                    <i class="fa-solid fa-triangle-exclamation text-white"></i>
                                </div>
                                <h4 class="font-semibold text-gray-900 dark:text-white">Có lỗi trong quá trình import
                                </h4>
                            </div>
                            <a href="{{ session('errorFile') }}" download
                                class="inline-flex items-center gap-2 px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg font-semibold transition-all shadow-md hover:shadow-lg">
                                <i class="fa-solid fa-file-arrow-down"></i>
                                <span>Tải file lỗi để xem chi tiết</span>
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <div class="space-y-6">
                <div
                    class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                    <div
                        class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-purple-50 to-pink-50 dark:from-purple-900/10 dark:to-pink-900/10">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-chart-simple text-purple-600 dark:text-purple-400"></i>
                            Thống kê
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div
                            class="flex items-center justify-between p-4 bg-gradient-to-br from-emerald-50 to-teal-50 dark:from-emerald-900/20 dark:to-teal-900/20 rounded-xl border border-emerald-200 dark:border-emerald-800">
                            <div>
                                <p class="text-xs text-gray-600 dark:text-slate-400 mb-1">Tổng bản ghi</p>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white">
                                    {{ number_format($duesCount ?? 0) }}</p>
                            </div>
                            <div
                                class="w-12 h-12 bg-gradient-to-br from-emerald-600 to-teal-600 rounded-xl flex items-center justify-center">
                                <i class="fa-solid fa-database text-white text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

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
                                    class="fa-solid fa-check-circle text-blue-600 mt-0.5"></i><span>Tải file mẫu Excel
                                    để đảm bảo đúng định dạng</span></li>
                            <li class="flex items-start gap-3"><i
                                    class="fa-solid fa-check-circle text-blue-600 mt-0.5"></i><span>Chọn năm áp dụng
                                    cho tất cả bản ghi</span></li>
                            <li class="flex items-start gap-3"><i
                                    class="fa-solid fa-check-circle text-blue-600 mt-0.5"></i><span>Điền thông tin theo
                                    đúng cột quy định</span></li>
                            <li class="flex items-start gap-3"><i
                                    class="fa-solid fa-check-circle text-blue-600 mt-0.5"></i><span>Đảm bảo MSSV không
                                    trùng lặp</span></li>
                            <li class="flex items-start gap-3"><i
                                    class="fa-solid fa-check-circle text-blue-600 mt-0.5"></i><span>Upload file và hệ
                                    thống sẽ tự động xử lý</span></li>
                            <li class="flex items-start gap-3"><i
                                    class="fa-solid fa-check-circle text-blue-600 mt-0.5"></i><span>Nếu có lỗi, tải
                                    file lỗi để xem chi tiết</span></li>
                        </ul>
                    </div>
                </div>

                <div
                    class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                    <div
                        class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/10 dark:to-orange-900/10">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-lightbulb text-amber-600 dark:text-amber-400"></i>
                            Nguyên tắc tính trạng thái
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4 text-sm">
                            <div
                                class="p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                                <div class="flex items-center gap-2 mb-2">
                                    <i class="fa-solid fa-check-double text-green-600"></i>
                                    <strong class="text-gray-900 dark:text-white">Đã đóng (đủ 3)</strong>
                                </div>
                                <p class="text-gray-700 dark:text-slate-300">Khi <strong>cả 3 cột</strong>: Đoàn phí,
                                    Hội phí, Phí CT Thanh niên đều được tích</p>
                            </div>
                            <div
                                class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
                                <div class="flex items-center gap-2 mb-2">
                                    <i class="fa-solid fa-exclamation-triangle text-amber-600"></i>
                                    <strong class="text-gray-900 dark:text-white">Chưa đủ</strong>
                                </div>
                                <p class="text-gray-700 dark:text-slate-300">Khi chưa đủ 3 loại phí bắt buộc</p>
                            </div>
                            <div
                                class="p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                                <div class="flex items-center gap-2 mb-2">
                                    <i class="fa-solid fa-info-circle text-blue-600"></i>
                                    <strong class="text-gray-900 dark:text-white">Lưu ý</strong>
                                </div>
                                <ul class="list-disc pl-5 space-y-1 text-gray-700 dark:text-slate-300">
                                    <li>LLCT không ảnh hưởng trạng thái</li>
                                    <li>Tổng tiền đóng <strong>do hệ thống tự tính</strong> từ 3 cột phí</li>
                                </ul>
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
                        <a href="{{ route('admin.pioneerDue.create') }}"
                            class="group flex items-center justify-between p-4 bg-gradient-to-br from-emerald-50 to-teal-50 dark:from-emerald-900/20 dark:to-teal-900/20 hover:from-emerald-100 hover:to-teal-100 dark:hover:from-emerald-900/30 dark:hover:to-teal-900/30 border-2 border-emerald-200 dark:border-emerald-800 rounded-xl transition-all">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-gradient-to-br from-emerald-600 to-teal-600 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-hand-holding-dollar text-white"></i>
                                </div>
                                <span class="font-semibold text-gray-900 dark:text-white">Nhập tay</span>
                            </div>
                            <i
                                class="fa-solid fa-arrow-right text-gray-400 group-hover:text-emerald-600 group-hover:translate-x-1 transition-all"></i>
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
            function displayFileName(input) {
                const fileNameDiv = document.getElementById('fileName');
                const fileNameSpan = fileNameDiv.querySelector('span');

                if (input.files && input.files[0]) {
                    const fileName = input.files[0].name;
                    const fileSize = (input.files[0].size / 1024).toFixed(2);
                    fileNameSpan.textContent = `${fileName} (${fileSize} KB)`;
                    fileNameDiv.classList.remove('hidden');
                } else {
                    fileNameDiv.classList.add('hidden');
                }
            }
        </script>
    </x-slot:footer>
</x-layout-admin>
