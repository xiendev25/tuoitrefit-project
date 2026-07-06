<x-layout-admin>
    <x-slot:title>Quét mã QR Điểm danh</x-slot:title>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-6 sm:mb-8">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl sm:rounded-2xl flex items-center justify-center shadow-lg flex-shrink-0">
                        <i class="fa-solid fa-qrcode text-white text-xl sm:text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">Điểm danh QR Code</h1>
                        <p class="text-gray-500 dark:text-slate-400 text-xs sm:text-sm mt-1">
                            Quét mã QR nhanh chóng để điểm danh sinh viên
                        </p>
                    </div>
                </div>
                <a href="{{ route('admin.attendance.create') }}"
                    class="w-full sm:w-auto px-4 sm:px-5 py-2.5 sm:py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg sm:rounded-xl text-sm font-semibold shadow-lg hover:shadow-xl transition-all transform hover:scale-105 flex items-center justify-center gap-2">
                    <i class="fas fa-pen text-sm"></i>
                    <span>Thêm thủ công</span>
                </a>
            </div>
        </div>

        <!-- Main Card -->
        <div class="bg-white dark:bg-slate-800 rounded-xl sm:rounded-2xl shadow-xl sm:shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">

            <form id="lookup-form" action="{{ route('admin.attendance.add') }}" method="GET">
                <div class="p-4 sm:p-6 md:p-8">

                    <!-- Step 1: Chọn hoạt động -->
                    <div class="mb-6 sm:mb-8">
                        <div class="flex items-center gap-2 sm:gap-3 mb-3 sm:mb-4">
                            <div class="w-7 h-7 sm:w-8 sm:h-8 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                                <span class="text-indigo-600 dark:text-indigo-400 font-bold text-xs sm:text-sm">1</span>
                            </div>
                            <h3 class="text-base sm:text-lg font-semibold text-gray-800 dark:text-white">Chọn hoạt động điểm danh</h3>
                        </div>

                        <div class="relative group">
                            <!--<div class="absolute left-3 sm:left-4 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-11 sm:h-11 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg sm:rounded-xl flex items-center justify-center group-focus-within:bg-indigo-100 dark:group-focus-within:bg-indigo-900/50 transition-colors z-10">
                                 <i class="fa-solid fa-calendar-check text-indigo-600 dark:text-indigo-400 text-sm sm:text-base"></i>
                            </div> -->
                            <select id="activity" name="activity_id"
                                class="w-full h-12 sm:h-14 pl-13 sm:pl-16 pr-10 sm:pr-12 rounded-lg sm:rounded-xl bg-gray-50 dark:bg-slate-700/50 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white appearance-none cursor-pointer text-sm sm:text-base">
                                <option value="">-- Vui lòng chọn hoạt động --</option>
                                @foreach ($activities as $row)
                                    <option value="{{ $row->id }}" @selected(($selectedActivityId ?? '') == $row->id)>
                                        {{ $row->activity_name }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="fa-solid fa-chevron-down absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none text-sm"></i>
                        </div>
                    </div>

                    <!-- Step 2: Quét QR Code -->
                    <div>
                        <div class="flex items-center gap-2 sm:gap-3 mb-3 sm:mb-4">
                            <div class="w-7 h-7 sm:w-8 sm:h-8 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                                <span class="text-green-600 dark:text-green-400 font-bold text-xs sm:text-sm">2</span>
                            </div>
                            <h3 class="text-base sm:text-lg font-semibold text-gray-800 dark:text-white">Quét mã QR sinh viên</h3>
                        </div>

                        <!-- Scanner UI -->
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-slate-700/50 dark:to-slate-800/50 rounded-xl sm:rounded-2xl p-4 sm:p-6 md:p-8 border-2 border-dashed border-gray-300 dark:border-slate-600">

                            <!-- Scan Button -->
                            <div class="flex flex-col items-center">
                                <button id="scanButton" type="button"
                                    class="group relative w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-4 bg-gradient-to-r from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 text-white rounded-xl sm:rounded-2xl text-sm sm:text-base font-semibold shadow-xl hover:shadow-2xl transition-all transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none flex items-center justify-center gap-2 sm:gap-3">
                                    <div class="w-8 h-8 sm:w-10 sm:h-10 bg-white/20 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-camera text-base sm:text-xl"></i>
                                    </div>
                                    <span class="text-base sm:text-lg font-bold">Bắt đầu quét</span>
                                    <div class="absolute -inset-1 bg-gradient-to-r from-green-500 to-emerald-600 rounded-xl sm:rounded-2xl blur opacity-30 group-hover:opacity-50 transition-opacity -z-10"></div>
                                </button>

                                <!-- QR Reader Container -->
                                <div id="qr-reader-container" class="w-full mt-4 sm:mt-6 hidden">
                                    <div class="relative max-w-md mx-auto">
                                        <div id="qr-reader" class="w-full rounded-xl sm:rounded-2xl overflow-hidden border-4 border-green-500 shadow-2xl"></div>

                                        <!-- Corner Decorations -->
                                        <div class="absolute top-0 left-0 w-6 h-6 sm:w-8 sm:h-8 border-t-4 border-l-4 border-green-400 rounded-tl-xl sm:rounded-tl-2xl"></div>
                                        <div class="absolute top-0 right-0 w-6 h-6 sm:w-8 sm:h-8 border-t-4 border-r-4 border-green-400 rounded-tr-xl sm:rounded-tr-2xl"></div>
                                        <div class="absolute bottom-0 left-0 w-6 h-6 sm:w-8 sm:h-8 border-b-4 border-l-4 border-green-400 rounded-bl-xl sm:rounded-bl-2xl"></div>
                                        <div class="absolute bottom-0 right-0 w-6 h-6 sm:w-8 sm:h-8 border-b-4 border-r-4 border-green-400 rounded-br-xl sm:rounded-br-2xl"></div>
                                    </div>
                                </div>

                                <!-- Scan Result Message -->
                                <div id="qr-reader-results" class="mt-3 sm:mt-4 min-h-[28px] text-center text-xs sm:text-sm font-medium w-full"></div>
                            </div>

                            <!-- Instructions -->
                            <div class="mt-4 sm:mt-6 flex items-start gap-2 sm:gap-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg sm:rounded-xl p-3 sm:p-4">
                                <i class="fa-solid fa-lightbulb text-blue-600 dark:text-blue-400 mt-0.5 flex-shrink-0 text-sm sm:text-base"></i>
                                <div class="text-xs sm:text-sm text-blue-800 dark:text-blue-300">
                                    <p class="font-semibold mb-1">Hướng dẫn:</p>
                                    <ul class="space-y-0.5 sm:space-y-1 list-disc list-inside">
                                        <li>Chọn hoạt động trước khi quét</li>
                                        <li>Đặt mã QR trong khung hình vuông</li>
                                        <li>Đảm bảo ánh sáng đủ và mã rõ ràng</li>
                                        <li>Hệ thống sẽ tự động nhận diện</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <input type="hidden" id="student_code" name="student_code" value="{{ request('student_code') }}">
            </form>

            <!-- Student Info & Confirm Section -->
            @isset($student)
                <div class="border-t-2 border-gray-200 dark:border-slate-700 bg-gradient-to-br from-green-50 to-emerald-50 dark:from-green-900/10 dark:to-emerald-900/10 p-4 sm:p-6 md:p-8">

                    <!-- Step 3: Xác nhận -->
                    <div class="flex items-center gap-2 sm:gap-3 mb-4 sm:mb-6">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                            <span class="text-green-600 dark:text-green-400 font-bold text-xs sm:text-sm">3</span>
                        </div>
                        <h3 class="text-base sm:text-lg font-semibold text-gray-800 dark:text-white">Xác nhận thông tin</h3>
                    </div>

                    <!-- Student Card -->
                    <div class="bg-white dark:bg-slate-800 rounded-xl sm:rounded-2xl shadow-lg border-2 border-green-200 dark:border-green-800 p-4 sm:p-6 mb-4 sm:mb-6">
                        <div class="flex flex-col sm:flex-row items-start gap-3 sm:gap-4">
                            <div class="w-14 h-14 sm:w-16 sm:h-16 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl sm:rounded-2xl flex items-center justify-center shadow-lg flex-shrink-0">
                                <i class="fa-solid fa-user-check text-white text-xl sm:text-2xl"></i>
                            </div>
                            <div class="flex-1 w-full min-w-0">
                                <div class="flex flex-col sm:flex-row items-start sm:items-start justify-between gap-3 sm:gap-4 mb-3">
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-lg sm:text-xl font-bold text-gray-900 dark:text-white mb-2 truncate">
                                            {{ $student->full_name }}
                                        </h4>
                                        <div class="flex flex-wrap gap-2">
                                            <span class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-lg text-xs font-semibold">
                                                <i class="fa-solid fa-id-card text-xs"></i>
                                                <span>{{ $student->student_code }}</span>
                                            </span>
                                            <span class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3 py-1 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 rounded-lg text-xs font-semibold">
                                                <i class="fa-solid fa-users text-xs"></i>
                                                <span>{{ $student->class }}</span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-center sm:text-right flex-shrink-0">
                                        <div class="text-xs text-gray-500 dark:text-slate-400 mb-1">Điểm hiện tại</div>
                                        <div class="text-2xl sm:text-3xl font-black text-green-600 dark:text-green-400">
                                            {{ number_format($student->activity_point, 1) }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Confirm Button -->
                    <form action="{{ route('admin.attendance.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="student_code" value="{{ $student->student_code }}">
                        <input type="hidden" name="activity_id" value="{{ $selectedActivityId }}">
                        <input type="hidden" name="location" value="Scan QR">

                        <button type="submit"
                            class="group relative w-full h-14 sm:h-16 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-bold rounded-xl sm:rounded-2xl shadow-xl sm:shadow-2xl hover:shadow-green-500/50 transition-all transform hover:scale-[1.02] active:scale-[0.98] flex items-center justify-center gap-2 sm:gap-3 text-base sm:text-lg">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/20 rounded-lg sm:rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check-circle text-xl sm:text-2xl"></i>
                            </div>
                            <span>Xác nhận điểm danh</span>
                            <div class="absolute -inset-1 bg-gradient-to-r from-green-600 to-emerald-600 rounded-xl sm:rounded-2xl blur-lg opacity-30 group-hover:opacity-50 transition-opacity -z-10"></div>
                        </button>
                    </form>

                    <!-- Success indicator -->
                    <div class="mt-3 sm:mt-4 flex items-center justify-center gap-2 text-green-600 dark:text-green-400 text-xs sm:text-sm font-medium">
                        <i class="fa-solid fa-circle-check animate-pulse"></i>
                        <span>Thông tin đã được xác minh</span>
                    </div>
                </div>
            @endisset
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mt-4 sm:mt-6">
            <div class="bg-white dark:bg-slate-800 rounded-lg sm:rounded-xl shadow-lg border border-gray-100 dark:border-slate-700 p-3 sm:p-4">
                <div class="flex items-center gap-2 sm:gap-3">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-users text-blue-600 dark:text-blue-400 text-sm sm:text-base"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs text-gray-500 dark:text-slate-400">Tổng hoạt động</div>
                        <div class="text-base sm:text-lg font-bold text-gray-900 dark:text-white">{{ count($activities) }}</div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-lg sm:rounded-xl shadow-lg border border-gray-100 dark:border-slate-700 p-3 sm:p-4">
                <div class="flex items-center gap-2 sm:gap-3">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-qrcode text-green-600 dark:text-green-400 text-sm sm:text-base"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs text-gray-500 dark:text-slate-400">Phương thức</div>
                        <div class="text-base sm:text-lg font-bold text-gray-900 dark:text-white">QR Code</div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-lg sm:rounded-xl shadow-lg border border-gray-100 dark:border-slate-700 p-3 sm:p-4">
                <div class="flex items-center gap-2 sm:gap-3">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-bolt text-purple-600 dark:text-purple-400 text-sm sm:text-base"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs text-gray-500 dark:text-slate-400">Trạng thái</div>
                        <div class="text-base sm:text-lg font-bold text-gray-900 dark:text-white">Sẵn sàng</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-slot:footer>
        <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const scanBtn = document.getElementById('scanButton');
                const scanTxt = scanBtn.querySelector('span');
                const scanIcon = scanBtn.querySelector('i');
                const activitySel = document.getElementById('activity');
                const qrWrap = document.getElementById('qr-reader-container');
                const qrEl = document.getElementById('qr-reader');
                const rs = document.getElementById('qr-reader-results');
                const studentCodeInput = document.getElementById('student_code');
                const formLookup = document.getElementById('lookup-form');

                const qr = new Html5Qrcode("qr-reader");
                let isScanning = false;

                // Responsive QR box size
                const getQrBoxSize = () => {
                    const width = window.innerWidth;
                    if (width < 640) return 200; // mobile
                    if (width < 768) return 220; // tablet
                    return 250; // desktop
                };

                function stop() {
                    if (isScanning) {
                        qr.stop().then(() => {
                            isScanning = false;
                            scanTxt.textContent = 'Bắt đầu quét';
                            scanIcon.className = 'fas fa-camera text-base sm:text-xl';
                            qrWrap.classList.add('hidden');
                        }).catch(() => {});
                    }
                }

                function onScanSuccess(decodedText) {
                    if (!activitySel.value) {
                        rs.innerHTML = '<span class="text-red-600 dark:text-red-400 font-semibold flex items-center justify-center gap-1.5 sm:gap-2"><i class="fa-solid fa-exclamation-triangle text-sm"></i> <span>Vui lòng chọn hoạt động trước!</span></span>';
                        return;
                    }
                    stop();
                    studentCodeInput.value = decodedText.trim();
                    rs.innerHTML = `<span class="text-green-600 dark:text-green-400 font-semibold flex items-center justify-center gap-1.5 sm:gap-2 animate-pulse"><i class="fa-solid fa-check-circle text-sm"></i> <span>Đã đọc MSSV: ${decodedText}</span></span>`;

                    scanBtn.disabled = true;
                    scanTxt.textContent = 'Đang xử lý...';
                    formLookup.submit();
                }

                scanBtn.addEventListener('click', () => {
                    if (!activitySel.value) {
                        rs.innerHTML = '<span class="text-amber-600 dark:text-amber-400 font-semibold flex items-center justify-center gap-1.5 sm:gap-2"><i class="fa-solid fa-exclamation-circle text-sm"></i> <span>Vui lòng chọn hoạt động trước!</span></span>';
                        activitySel.classList.add('animate-shake');
                        setTimeout(() => activitySel.classList.remove('animate-shake'), 500);
                        return;
                    }

                    if (isScanning) {
                        stop();
                        rs.innerHTML = '';
                        return;
                    }

                    rs.innerHTML = '<span class="text-gray-500 dark:text-slate-400 flex items-center justify-center gap-1.5 sm:gap-2"><i class="fa-solid fa-spinner fa-spin text-sm"></i> <span>Đang khởi động camera...</span></span>';
                    qrWrap.classList.remove('hidden');

                    const qrBoxSize = getQrBoxSize();
                    qr.start({ facingMode: 'environment' }, 
                             { fps: 10, qrbox: { width: qrBoxSize, height: qrBoxSize } },
                             onScanSuccess)
                        .then(() => {
                            isScanning = true;
                            scanTxt.textContent = 'Dừng quét';
                            scanIcon.className = 'fas fa-stop text-base sm:text-xl';
                            rs.innerHTML = '<span class="text-blue-600 dark:text-blue-400 font-medium flex items-center justify-center gap-1.5 sm:gap-2"><i class="fa-solid fa-crosshairs fa-pulse text-sm"></i> <span>Đưa mã QR vào khung hình...</span></span>';
                        })
                        .catch(() => {
                            rs.innerHTML = '<span class="text-red-600 dark:text-red-400 font-semibold flex items-center justify-center gap-1.5 sm:gap-2"><i class="fa-solid fa-camera-slash text-sm"></i> <span class="text-center">Không thể mở camera. Vui lòng cấp quyền truy cập.</span></span>';
                            qrWrap.classList.add('hidden');
                        });
                });

                activitySel.addEventListener('change', () => {
                    if (isScanning) {
                        stop();
                        rs.innerHTML = '';
                    }
                });
            });
        </script>

        <style>
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-10px); }
                75% { transform: translateX(10px); }
            }

            .animate-shake {
                animation: shake 0.5s ease-in-out;
            }

            /* QR Reader responsive styling */
            #qr-reader video {
                border-radius: 0.75rem;
            }

            @media (min-width: 640px) {
                #qr-reader video {
                    border-radius: 1rem;
                }
            }
        </style>
    </x-slot:footer>
</x-layout-admin>