<x-layout-admin>
    <x-slot:title>Nhập danh sách sinh viên</x-slot:title>

    <div class="max-w-[1400px] mx-auto space-y-8">
        <div
            class="relative overflow-hidden bg-gradient-to-r from-green-600 via-emerald-600 to-teal-600 rounded-2xl shadow-2xl">
            <div class="absolute inset-0 bg-black/10"></div>
            <div class="absolute -right-16 -top-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>

            <div class="relative p-8 md:p-12">
                <div class="flex items-center justify-between flex-wrap gap-6">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold text-white mb-2 flex items-center gap-3">
                            <i class="fa-solid fa-file-excel"></i>
                            Nhập danh sách sinh viên
                        </h1>
                        <p class="text-green-100 text-lg">
                            Upload file Excel để thêm nhiều sinh viên cùng lúc
                        </p>
                    </div>
                    <a href="{{ route('admin.student.index') }}"
                        class="px-5 py-3 bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white rounded-xl font-semibold transition-all flex items-center gap-2">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span class="hidden sm:inline">Quay lại</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div
                class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                <div
                    class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/10 dark:to-emerald-900/10">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white flex items-center gap-3">
                        <i class="fa-solid fa-cloud-arrow-up text-green-600 dark:text-green-400"></i>
                        Tải lên file Excel
                    </h2>
                </div>

                <form action="{{ route('admin.student.import.store') }}" method="POST" enctype="multipart/form-data"
                    class="p-8 space-y-6">
                    @csrf

                    <div class="relative">
                        <label for="file"
                            class="block text-sm font-semibold text-gray-700 dark:text-slate-300 mb-3">
                            <i class="fa-solid fa-paperclip mr-1"></i> Chọn file Excel
                        </label>

                        <div class="relative group">
                            <input type="file" name="file" id="file" accept=".xlsx,.xls"
                                class="block w-full text-sm text-gray-900 dark:text-white
                                file:mr-4 file:py-3 file:px-6
                                file:rounded-xl file:border-0
                                file:text-sm file:font-semibold
                                file:bg-gradient-to-r file:from-green-600 file:to-emerald-600
                                file:text-white
                                hover:file:from-green-700 hover:file:to-emerald-700
                                file:cursor-pointer file:transition-all
                                cursor-pointer
                                border-2 border-dashed border-gray-300 dark:border-slate-600
                                rounded-xl p-4
                                hover:border-green-500 dark:hover:border-green-500
                                bg-gray-50 dark:bg-slate-700/50
                                transition-all duration-300
                                focus:outline-none focus:ring-2 focus:ring-green-500"
                                onchange="displayFileName(this)" />

                            <div
                                class="absolute inset-0 pointer-events-none flex items-center justify-center opacity-0 group-hover:opacity-10 transition-opacity">
                                <i class="fa-solid fa-file-arrow-up text-8xl text-green-600"></i>
                            </div>
                        </div>

                        <div id="fileName" class="mt-3 text-sm text-gray-600 dark:text-slate-400 hidden">
                            <i class="fa-solid fa-file-check text-green-600 mr-1"></i>
                            <span></span>
                        </div>

                        <p class="text-xs text-gray-500 dark:text-slate-400 mt-3 flex items-center gap-2">
                            <i class="fa-solid fa-info-circle text-blue-500"></i>
                            Định dạng hỗ trợ: <strong>.xlsx, .xls</strong> (Excel)
                        </p>
                    </div>

                    <div
                        class="bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-blue-900/20 dark:to-cyan-900/20 border-2 border-blue-200 dark:border-blue-800 rounded-xl p-5">
                        <h4 class="font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-table-columns text-blue-600 dark:text-blue-400"></i>
                            Cấu trúc file Excel bắt buộc
                        </h4>
                        <div class="space-y-2 text-sm text-gray-700 dark:text-slate-300">
                            <div class="flex items-center gap-2">
                                <span
                                    class="w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">1</span>
                                <strong>Cột A:</strong> MSSV (Mã số sinh viên)
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">2</span>
                                <strong>Cột B:</strong> HỌ VÀ TÊN (Họ tên đầy đủ)
                            </div>
                            <div class="flex items-center gap-2">
                                <span
                                    class="w-6 h-6 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold">3</span>
                                <strong>Cột C:</strong> LỚP (Mã lớp)
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-slate-700">
                        <a href="{{ route('admin.student.import.template') }}"
                            class="group inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white rounded-xl shadow-lg hover:shadow-xl font-semibold transition-all transform hover:scale-105">
                            <i class="fa-solid fa-download group-hover:animate-bounce"></i>
                            <span>Tải file mẫu</span>
                        </a>

                        <button type="submit"
                            class="group inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white rounded-xl shadow-lg hover:shadow-xl font-semibold transition-all transform hover:scale-105">
                            <i class="fa-solid fa-upload group-hover:animate-bounce"></i>
                            <span>Tải lên & Nhập</span>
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
                        class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-cyan-50 to-blue-50 dark:from-cyan-900/10 dark:to-blue-900/10">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-circle-info text-cyan-600 dark:text-cyan-400"></i>
                            Hướng dẫn
                        </h3>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-3 text-sm text-gray-700 dark:text-slate-300">
                            <li class="flex items-start gap-3">
                                <i class="fa-solid fa-check-circle text-green-600 mt-0.5"></i>
                                <span>Tải file mẫu Excel để đảm bảo đúng định dạng</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fa-solid fa-check-circle text-green-600 mt-0.5"></i>
                                <span>Điền thông tin sinh viên vào các cột tương ứng</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fa-solid fa-check-circle text-green-600 mt-0.5"></i>
                                <span>Đảm bảo MSSV không trùng lặp với dữ liệu hiện có</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fa-solid fa-check-circle text-green-600 mt-0.5"></i>
                                <span>Upload file và hệ thống sẽ tự động xử lý</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <i class="fa-solid fa-check-circle text-green-600 mt-0.5"></i>
                                <span>Nếu có lỗi, tải file lỗi để xem chi tiết</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div
                    class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                    <div
                        class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/10 dark:to-orange-900/10">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                            <i class="fa-solid fa-bolt text-amber-600 dark:text-amber-400"></i>
                            Thao tác khác
                        </h3>
                    </div>
                    <div class="p-6 space-y-3">
                        <a href="{{ route('admin.student.create') }}"
                            class="group flex items-center justify-between p-4 bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 hover:from-indigo-100 hover:to-purple-100 dark:hover:from-indigo-900/30 dark:hover:to-purple-900/30 border-2 border-indigo-200 dark:border-indigo-800 rounded-xl transition-all">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-user-plus text-white"></i>
                                </div>
                                <span class="font-semibold text-gray-900 dark:text-white">Thêm SV thủ công</span>
                            </div>
                            <i
                                class="fa-solid fa-arrow-right text-gray-400 group-hover:text-indigo-600 group-hover:translate-x-1 transition-all"></i>
                        </a>

                        <a href="{{ route('admin.student.index') }}"
                            class="group flex items-center justify-between p-4 bg-gradient-to-br from-blue-50 to-cyan-50 dark:from-blue-900/20 dark:to-cyan-900/20 hover:from-blue-100 hover:to-cyan-100 dark:hover:from-blue-900/30 dark:hover:to-cyan-900/30 border-2 border-blue-200 dark:border-blue-800 rounded-xl transition-all">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-gradient-to-br from-blue-600 to-cyan-600 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-list text-white"></i>
                                </div>
                                <span class="font-semibold text-gray-900 dark:text-white">Danh sách SV</span>
                            </div>
                            <i
                                class="fa-solid fa-arrow-right text-gray-400 group-hover:text-blue-600 group-hover:translate-x-1 transition-all"></i>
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
