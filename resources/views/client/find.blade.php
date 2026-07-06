<x-layout-app>
    <x-slot:title>Tra cứu điểm rèn luyện</x-slot:title>

    <section class="min-h-screen py-12 md:py-20 relative overflow-hidden">
        {{-- Background Decoration --}}
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-blue-400/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-purple-400/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="container mx-auto px-4 max-w-5xl relative z-10">
            
            {{-- Header --}}
            <div class="text-center mb-12">
                <span class="text-blue-600 font-bold tracking-wider uppercase text-sm mb-2 block">Dữ liệu đoàn hội</span>
                <h1 class="text-3xl md:text-5xl font-black text-slate-900 dark:text-white mb-4">
                    Tra cứu <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">Hoạt Động</span>
                </h1>
                <p class="text-slate-500 max-w-2xl mx-auto">
                    Nhập mã số sinh viên để kiểm tra điểm rèn luyện, lịch sử tham gia hoạt động và trạng thái đóng đoàn phí.
                </p>
            </div>

            {{-- Search Box --}}
            <div class="bg-white dark:bg-slate-900 rounded-[2rem] shadow-xl shadow-slate-200/50 dark:shadow-black/20 p-6 md:p-10 border border-slate-100 dark:border-slate-800 mb-10">
                <form action="{{ route('find') }}" method="GET" id="lookup-form" class="max-w-2xl mx-auto">
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                            <i class="fa-solid fa-magnifying-glass text-slate-400 group-focus-within:text-blue-600 transition-colors"></i>
                        </div>
                        <input type="text" id="student_code_input" name="code" 
                            value="{{ old('code', $code ?? '') }}" 
                            placeholder="Nhập 10 số MSSV..." 
                            class="block w-full pl-12 pr-5 py-4 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-blue-500 focus:bg-white dark:focus:bg-slate-900 text-slate-900 dark:text-white rounded-2xl outline-none font-bold text-lg transition-all"
                            maxlength="10" inputmode="numeric" autocomplete="off" />
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                            <span class="text-xs font-bold text-slate-400 bg-slate-200 dark:bg-slate-700 px-2 py-1 rounded">MSSV</span>
                        </div>
                    </div>
                </form>

                {{-- Alerts --}}
                @if (session('error') || session('warning'))
                    <div class="mt-6 max-w-2xl mx-auto space-y-4">
                        @if (session('error'))
                            <x-alert type="error" title="Không tìm thấy" :message="session('error')" />
                        @endif
                        @if (session('warning'))
                            <x-alert type="warning" title="Lưu ý" :message="session('warning')" />
                        @endif
                    </div>
                @endif
            </div>

            {{-- Result Section --}}
            @if (empty($code))
                <div class="text-center py-12 opacity-60">
                    <i class="fa-solid fa-id-card text-6xl text-slate-200 dark:text-slate-800 mb-4"></i>
                    <p class="text-slate-500">Vui lòng nhập MSSV để bắt đầu tra cứu</p>
                </div>
            @elseif(!empty($student))
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    {{-- Left Column: Student Card --}}
                    <div class="lg:col-span-1">
                        <div class="bg-gradient-to-br from-blue-600 to-indigo-700 rounded-[2.5rem] p-8 text-white shadow-2xl relative overflow-hidden sticky top-24">
                            {{-- Decor --}}
                            <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
                            <div class="absolute bottom-0 left-0 -ml-8 -mb-8 w-32 h-32 bg-black/10 rounded-full blur-2xl"></div>
                            
                            <div class="relative z-10 text-center">
                                <div class="w-24 h-24 mx-auto bg-white/20 backdrop-blur rounded-full flex items-center justify-center text-3xl font-black mb-4 border-4 border-white/10 shadow-inner">
                                    {{ strtoupper(mb_substr($student->full_name ?? '', 0, 1, 'UTF-8')) }}
                                </div>
                                <h2 class="text-2xl font-black mb-1 leading-tight">{{ $student->full_name }}</h2>
                                <p class="text-blue-200 font-medium mb-6 font-mono tracking-wide">{{ $student->student_code }}</p>

                                <div class="space-y-3 text-sm text-left bg-black/20 rounded-2xl p-5 backdrop-blur-sm border border-white/5">
                                    <div class="flex justify-between items-center border-b border-white/10 pb-2">
                                        <span class="text-blue-200">Lớp</span>
                                        <span class="font-bold">{{ $student->class }}</span>
                                    </div>
                                    
                                    {{-- Chức vụ --}}
                                    @php
                                        $roleName = optional(optional($student->student_roles)->role)->name;
                                        // THAY ĐỔI: Bỏ ép kiểu (int)
                                        $rolePoint = optional(optional($student->student_roles)->role)->point ?? 0;
                                        $roleMap = [
                                            'Lớp trưởng' => 'crown',
                                            'Bí thư' => 'medal',
                                            'Ban Chấp Hành' => 'users-gear',
                                        ];
                                    @endphp
                                    @if($roleName)
                                        <div class="flex justify-between items-center border-b border-white/10 pb-2">
                                            <span class="text-blue-200">Chức vụ</span>
                                            <span class="font-bold text-yellow-300">
                                                <i class="fa-solid fa-{{ $roleMap[$roleName] ?? 'star' }} mr-1"></i> {{ $roleName }}
                                            </span>
                                        </div>
                                    @endif

                                    <div class="flex justify-between items-center border-b border-white/10 pb-2">
                                        <span class="text-blue-200">LLCT</span>
                                        @if($student->llct_number)
                                            <span class="font-bold text-emerald-300"><i class="fa-solid fa-check mr-1"></i> Đã nộp</span>
                                        @else
                                            <span class="font-bold text-rose-300"><i class="fa-solid fa-xmark mr-1"></i> Chưa nộp</span>
                                        @endif
                                    </div>

                                    @php $hasPioneerDue = !empty($pioneerDue) && $pioneerDue->status == 1; @endphp
                                    <div class="flex justify-between items-center">
                                        <span class="text-blue-200">Đoàn phí</span>
                                        @if($hasPioneerDue)
                                            <span class="px-2 py-0.5 bg-emerald-500/20 text-emerald-300 rounded text-xs font-black uppercase">Đã đóng</span>
                                        @else
                                            <span class="px-2 py-0.5 bg-rose-500/20 text-rose-300 rounded text-xs font-black uppercase">Chưa đóng</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Total Point --}}
                                @php
                                    // THAY ĐỔI: Sử dụng sum trực tiếp để lấy giá trị thực (thập phân)
                                    $attendancesPoint = $attendances->sum(fn($att) => $att->activity->point ?? 0);
                                    $totalPoint = $hasPioneerDue ? ($attendancesPoint + $rolePoint) : 0;
                                @endphp
                                <div class="mt-6 pt-6 border-t border-white/10">
                                    <div class="text-blue-200 text-xs font-bold uppercase mb-1">Tổng điểm rèn luyện</div>
                                    {{-- Hiển thị số thập phân --}}
                                    <div class="text-5xl font-black tracking-tight">{{ $totalPoint }}</div>
                                    @if(!$hasPioneerDue)
                                        <p class="text-xs text-rose-300 mt-2 font-bold"><i class="fa-solid fa-triangle-exclamation"></i> Chưa tính điểm do chưa đóng Đoàn phí</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Right Column: History --}}
                    <div class="lg:col-span-2">
                        <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] border border-slate-100 dark:border-slate-800 shadow-lg overflow-hidden">
                            <div class="px-8 py-6 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center">
                                <h3 class="font-black text-xl text-slate-800 dark:text-white">Lịch sử tham gia</h3>
                                <span class="bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 text-xs font-bold px-3 py-1 rounded-full">
                                    {{ count($attendances) }} Hoạt động
                                </span>
                            </div>

                            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                                {{-- Điểm chức vụ --}}
                                @if ($roleName)
                                    <div class="p-6 flex items-start gap-4 bg-yellow-50/50 dark:bg-yellow-900/10">
                                        <div class="w-12 h-12 rounded-2xl bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600 flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-trophy"></i>
                                        </div>
                                        <div class="flex-1">
                                            <h4 class="font-bold text-slate-900 dark:text-white">Điểm cộng chức vụ</h4>
                                            <p class="text-sm text-slate-500 mt-1">Nhiệm kỳ hiện tại</p>
                                        </div>
                                        <div class="text-right">
                                            @if($hasPioneerDue)
                                                <span class="block font-black text-emerald-600 dark:text-emerald-400">+{{ $rolePoint }}</span>
                                            @else
                                                <span class="block font-black text-slate-400">0</span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                @forelse($attendances as $row)
                                    {{-- THAY ĐỔI: Bỏ ép kiểu (int) --}}
                                    @php $p = $row->activity->point ?? 0; @endphp
                                    <div class="p-6 flex items-start gap-4 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
                                        <div class="w-12 h-12 rounded-2xl bg-blue-50 dark:bg-blue-900/20 text-blue-600 flex items-center justify-center shrink-0">
                                            <i class="fa-solid fa-calendar-check"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="font-bold text-slate-900 dark:text-white truncate pr-2">
                                                {{ $row->activity->activity_name ?? 'N/A' }}
                                            </h4>
                                            @if($row->activity->description)
                                                <p class="text-sm text-slate-500 mt-1 line-clamp-1">{{ $row->activity->description }}</p>
                                            @endif
                                            <div class="mt-2 flex items-center text-xs text-slate-400 font-medium">
                                                <i class="fa-regular fa-clock mr-1.5"></i> {{ optional($row->created_at)->format('d/m/Y') }}
                                            </div>
                                        </div>
                                        <div class="text-right shrink-0">
                                            @if($hasPioneerDue)
                                                <span class="block font-black text-emerald-600 dark:text-emerald-400">+{{ $p }}</span>
                                            @else
                                                <span class="block font-black text-slate-400">0</span>
                                            @endif
                                            <span class="text-[10px] uppercase font-bold text-slate-400">Điểm</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="p-12 text-center">
                                        <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-100 dark:bg-slate-800 rounded-full text-slate-400 mb-4">
                                            <i class="fa-solid fa-clipboard-list text-2xl"></i>
                                        </div>
                                        <p class="text-slate-500 font-medium">Chưa có hoạt động nào được ghi nhận</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <x-slot:footer>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const formLookup = document.getElementById('lookup-form');
                const input = document.getElementById('student_code_input');
                if (formLookup && input) {
                    input.addEventListener('input', () => {
                        const digits = input.value.replace(/\D/g, '').slice(0, 10);
                        input.value = digits;
                        if (digits.length === 10) formLookup.submit();
                    });
                }
            });
        </script>
    </x-slot:footer>
</x-layout-app>