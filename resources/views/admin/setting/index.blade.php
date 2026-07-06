<x-layout-admin>
    <x-slot:title>Cấu hình website</x-slot:title>

    <div class="max-w-[1600px] mx-auto space-y-8">

        <div
            class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-2xl shadow-2xl">
            <div class="absolute inset-0 bg-black/10"></div>
            <div class="absolute -right-16 -top-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>

            <div class="relative p-8 md:p-12">
                <div class="flex items-center justify-between flex-wrap gap-6">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold text-white mb-2 flex items-center gap-3">
                            <i class="fa-solid fa-cog"></i>
                            Cấu hình Website
                        </h1>
                        <p class="text-indigo-100 text-lg">
                            Quản lý thông tin chung, branding và SEO của website
                        </p>
                    </div>
                    <a href="{{ route('admin.dashboard') }}"
                        class="px-5 py-3 bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white rounded-xl font-semibold transition-all flex items-center gap-2">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span class="hidden sm:inline">Quay lại</span>
                    </a>
                </div>
            </div>
        </div>

        @php
            $isEdit = isset($setting) && $setting;
            $action = $isEdit ? route('admin.setting.update') : route('admin.setting.store');
            $method = $isEdit ? 'PUT' : 'POST';
        @endphp

        <form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

                <div class="xl:col-span-2 space-y-6">

                    <div
                        class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                        <div
                            class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-blue-50 to-cyan-50 dark:from-blue-900/10 dark:to-cyan-900/10">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                                    <i class="fa-solid fa-info-circle text-blue-600 dark:text-blue-400"></i>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Thông tin cơ bản</h2>
                                    <p class="text-xs text-gray-500 dark:text-slate-400">Thông tin chung về website</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 space-y-6">
                            <div class="group">
                                <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    <i class="fa-solid fa-globe mr-1 text-blue-600"></i> Tên website
                                </label>
                                <input type="text" name="title" value="{{ old('title', $setting->title ?? '') }}"
                                    placeholder="Ví dụ: FIT - HITC Website"
                                    class="w-full h-12 px-4 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                @error('title')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="group">
                                <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    <i class="fa-solid fa-envelope mr-1 text-green-600"></i> Email liên hệ
                                </label>
                                <input type="email" name="email" value="{{ old('email', $setting->email ?? '') }}"
                                    placeholder="contact@fit.hitc.edu.vn"
                                    class="w-full h-12 px-4 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-green-500 focus:ring-4 focus:ring-green-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                @error('email')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                        <div
                            class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-green-50 to-emerald-50 dark:from-green-900/10 dark:to-emerald-900/10">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-xl flex items-center justify-center">
                                    <i
                                        class="fa-solid fa-magnifying-glass-chart text-green-600 dark:text-green-400"></i>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">SEO & Meta Tags</h2>
                                    <p class="text-xs text-gray-500 dark:text-slate-400">Tối ưu hóa công cụ tìm kiếm</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 space-y-6">
                            <div class="group">
                                <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    <i class="fa-solid fa-tags mr-1 text-purple-600"></i> Meta Keywords
                                </label>
                                <input type="text" name="metaKeywords"
                                    value="{{ old('metaKeywords', $setting->metaKeywords ?? '') }}"
                                    placeholder="từ khóa, cách nhau, bằng dấu phẩy"
                                    class="w-full h-12 px-4 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-purple-500 focus:ring-4 focus:ring-purple-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400">
                                @error('metaKeywords')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="group">
                                <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                    <i class="fa-solid fa-align-left mr-1 text-green-600"></i> Meta Description
                                </label>
                                <textarea name="metaDescription" rows="4" placeholder="Mô tả ngắn gọn về website (150-160 ký tự)" maxlength="160"
                                    class="w-full px-4 py-3 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-green-500 focus:ring-4 focus:ring-green-500/10 transition-all text-gray-900 dark:text-white placeholder:text-gray-400 resize-none">{{ old('metaDescription', $setting->metaDescription ?? '') }}</textarea>
                                @error('metaDescription')
                                    <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                        <div
                            class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-emerald-50 to-teal-50 dark:from-emerald-900/10 dark:to-teal-900/10">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center">
                                    <i
                                        class="fa-solid fa-hand-holding-dollar text-emerald-600 dark:text-emerald-400"></i>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Mức phí & Học vụ</h2>
                                    <p class="text-xs text-gray-500 dark:text-slate-400">Thiết lập số tiền mặc định và
                                        niên học</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="group">
                                    <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                        <i class="fa-solid fa-circle-dot mr-1 text-emerald-600"></i> Đoàn phí
                                    </label>
                                    <div class="relative">
                                        <input type="number" min="0" step="1000" name="youth_union_fee"
                                            value="{{ old('youth_union_fee', $config->youth_union_fee ?? 24000) }}"
                                            class="w-full h-12 pr-12 pl-4 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all text-gray-900 dark:text-white"
                                            placeholder="24000">
                                        <span
                                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm font-medium">đ</span>
                                    </div>
                                    @error('youth_union_fee')
                                        <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                        <i class="fa-solid fa-circle-dot mr-1 text-blue-600"></i> Hội phí
                                    </label>
                                    <div class="relative">
                                        <input type="number" min="0" step="1000"
                                            name="student_association_fee"
                                            value="{{ old('student_association_fee', $config->student_association_fee ?? 12000) }}"
                                            class="w-full h-12 pr-12 pl-4 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all text-gray-900 dark:text-white"
                                            placeholder="12000">
                                        <span
                                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm font-medium">đ</span>
                                    </div>
                                    @error('student_association_fee')
                                        <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                        <i class="fa-solid fa-circle-dot mr-1 text-purple-600"></i> Phí CT TN
                                    </label>
                                    <div class="relative">
                                        <input type="number" min="0" step="1000" name="youth_project_fee"
                                            value="{{ old('youth_project_fee', $config->youth_project_fee ?? 6000) }}"
                                            class="w-full h-12 pr-12 pl-4 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-purple-500 focus:ring-4 focus:ring-purple-500/10 transition-all text-gray-900 dark:text-white"
                                            placeholder="6000">
                                        <span
                                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm font-medium">đ</span>
                                    </div>
                                    @error('youth_project_fee')
                                        <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="group">
                                    <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                        <i class="fa-solid fa-calendar mr-1 text-pink-600"></i> Năm học
                                    </label>
                                    <input type="text" name="school_year"
                                        value="{{ old('school_year', $config->school_year ?? '2025') }}"
                                        placeholder="VD: 2025"
                                        class="w-full h-12 px-4 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-pink-500 focus:ring-4 focus:ring-pink-500/10 transition-all text-gray-900 dark:text-white">
                                    @error('school_year')
                                        <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                <div class="group">
                                    <label class="block text-sm font-semibold mb-2 text-gray-700 dark:text-slate-300">
                                        <i class="fa-solid fa-book mr-1 text-indigo-600"></i> Học kỳ
                                    </label>
                                    @php
                                        $sem = old('semester', $config->semester ?? '1');
                                    @endphp
                                    <select name="semester"
                                        class="w-full h-12 px-4 rounded-lg bg-white dark:bg-slate-700 border-2 border-gray-200 dark:border-slate-600 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-gray-900 dark:text-white">
                                        <option value="1" {{ $sem == '1' ? 'selected' : '' }}>Học kỳ 1</option>
                                        <option value="2" {{ $sem == '2' ? 'selected' : '' }}>Học kỳ 2</option>
                                    </select>
                                    @error('semester')
                                        <p class="text-red-500 text-xs font-medium mt-2 flex items-center gap-1">
                                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                        </p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">

                    <div
                        class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                        <div
                            class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-purple-50 to-pink-50 dark:from-purple-900/10 dark:to-pink-900/10">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                                    <i class="fa-solid fa-image text-purple-600 dark:text-purple-400"></i>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Branding</h2>
                                    <p class="text-xs text-gray-500 dark:text-slate-400">Logo & hình ảnh</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 space-y-4">

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700 dark:text-slate-300">
                                    <i class="fa-solid fa-icons mr-1 text-blue-500"></i> Favicon
                                </label>
                                <div
                                    class="border-2 border-dashed border-gray-300 dark:border-slate-600 rounded-xl p-4 hover:border-blue-500 dark:hover:border-blue-500 transition-colors bg-gray-50 dark:bg-slate-700/30">
                                    <div class="text-center">
                                        @if (!empty($setting?->favicon))
                                            <img src="{{ asset($setting->favicon) }}" alt="Favicon"
                                                class="h-12 object-contain mx-auto mb-2">
                                            <div class="text-xs text-green-600 dark:text-green-400 font-medium mb-2">
                                                <i class="fa-solid fa-check-circle"></i> Đã tải lên
                                            </div>
                                        @else
                                            <i
                                                class="fa-solid fa-image text-3xl text-gray-300 dark:text-slate-600 mb-2"></i>
                                        @endif
                                        <label
                                            class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 bg-blue-100 dark:bg-blue-900/30 hover:bg-blue-200 dark:hover:bg-blue-900/50 text-blue-700 dark:text-blue-400 rounded-lg text-xs font-semibold transition-all">
                                            <i class="fa-solid fa-upload"></i>
                                            <span>Chọn file</span>
                                            <input type="file" name="favicon"
                                                accept=".jpg,.jpeg,.png,.webp,.svg,.ico" class="hidden">
                                        </label>
                                        <p class="text-xs text-gray-500 dark:text-slate-400 mt-2">ICO, PNG (32x32)</p>
                                    </div>
                                </div>
                                @error('favicon')
                                    <p class="text-red-500 text-xs font-medium flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700 dark:text-slate-300">
                                    <i class="fa-solid fa-share-nodes mr-1 text-green-500"></i> Ảnh chia sẻ (OG)
                                </label>
                                <div
                                    class="border-2 border-dashed border-gray-300 dark:border-slate-600 rounded-xl p-4 hover:border-green-500 dark:hover:border-green-500 transition-colors bg-gray-50 dark:bg-slate-700/30">
                                    <div class="text-center">
                                        @php
                                            $ogPath = $setting->metaImage ?? null;
                                        @endphp
                                        @if (!empty($ogPath))
                                            <img src="{{ asset($ogPath) }}" alt="OG Image"
                                                class="h-16 w-full object-cover mx-auto mb-2 rounded-lg">
                                            <div class="text-xs text-green-600 dark:text-green-400 font-medium mb-2">
                                                <i class="fa-solid fa-check-circle"></i> Đã tải lên
                                            </div>
                                        @else
                                            <i
                                                class="fa-solid fa-image text-3xl text-gray-300 dark:text-slate-600 mb-2"></i>
                                        @endif
                                        <label
                                            class="cursor-pointer inline-flex items-center gap-2 px-4 py-2 bg-green-100 dark:bg-green-900/30 hover:bg-green-200 dark:hover:bg-green-900/50 text-green-700 dark:text-green-400 rounded-lg text-xs font-semibold transition-all">
                                            <i class="fa-solid fa-upload"></i>
                                            <span>Chọn file</span>
                                            <input type="file" name="metaImage" accept=".jpg,.jpeg,.png,.webp"
                                                class="hidden">
                                        </label>
                                        <p class="text-xs text-gray-500 dark:text-slate-400 mt-2">JPG, PNG (1200x630)
                                        </p>
                                    </div>
                                </div>
                                @error('metaImage')
                                    <p class="text-red-500 text-xs font-medium flex items-center gap-1">
                                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div
                        class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                        <div
                            class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/10 dark:to-orange-900/10">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 rounded-xl flex items-center justify-center">
                                    <i class="fa-solid fa-lightbulb text-amber-600 dark:text-amber-400"></i>
                                </div>
                                <div>
                                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Hướng dẫn</h2>
                                    <p class="text-xs text-gray-500 dark:text-slate-400">Tips & best practices</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6">
                            <ul class="space-y-3 text-sm text-gray-700 dark:text-slate-300">
                                <li class="flex items-start gap-3">
                                    <i class="fa-solid fa-check-circle text-amber-600 mt-0.5"></i>
                                    <span><strong>Logo:</strong> Tối ưu kích thước < 500KB, nền trong suốt
                                            (PNG/SVG)</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <i class="fa-solid fa-check-circle text-amber-600 mt-0.5"></i>
                                    <span><strong>Favicon:</strong> Kích thước 32x32px hoặc 16x16px, định dạng ICO hoặc
                                        PNG</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <i class="fa-solid fa-check-circle text-amber-600 mt-0.5"></i>
                                    <span><strong>OG Image:</strong> Kích thước khuyến nghị 1200x630px cho social
                                        media</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <i class="fa-solid fa-check-circle text-amber-600 mt-0.5"></i>
                                    <span><strong>Meta Title:</strong> Nên từ 50-60 ký tự để hiển thị tốt trên
                                        Google</span>
                                </li>
                                <li class="flex items-start gap-3">
                                    <i class="fa-solid fa-check-circle text-amber-600 mt-0.5"></i>
                                    <span><strong>Meta Description:</strong> Từ 150-160 ký tự, mô tả ngắn gọn và thu
                                        hút</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div
                        class="bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 border-2 border-indigo-200 dark:border-indigo-800 rounded-xl p-5">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center">
                                <i class="fa-solid fa-info text-white"></i>
                            </div>
                            <h3 class="font-semibold text-gray-900 dark:text-white">Trạng thái</h3>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-700 dark:text-slate-300">Cấu hình:</span>
                                @if ($isEdit)
                                    <span
                                        class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded text-xs font-semibold">
                                        <i class="fa-solid fa-check-circle"></i> Đã có
                                    </span>
                                @else
                                    <span
                                        class="px-2 py-1 bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400 rounded text-xs font-semibold">
                                        <i class="fa-solid fa-exclamation-circle"></i> Chưa có
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-gray-100 dark:border-slate-700 p-6">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                    <div class="text-sm text-gray-600 dark:text-slate-400">
                        <i class="fa-solid fa-info-circle mr-1"></i>
                        Nhấn <strong>{{ $isEdit ? 'Cập nhật' : 'Lưu' }}</strong> để áp dụng thay đổi
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('admin.dashboard') }}"
                            class="px-6 py-3 bg-gray-200 dark:bg-slate-700 hover:bg-gray-300 dark:hover:bg-slate-600 text-gray-800 dark:text-white rounded-xl font-semibold transition-all flex items-center gap-2">
                            <i class="fa-solid fa-xmark"></i>
                            <span>Hủy</span>
                        </a>
                        <button type="submit"
                            class="group relative px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-xl shadow-lg hover:shadow-xl font-semibold transition-all transform hover:scale-105 flex items-center gap-2">
                            <i class="fa-solid fa-save group-hover:animate-bounce"></i>
                            <span>{{ $isEdit ? 'Cập nhật cấu hình' : 'Lưu cấu hình' }}</span>
                            <div
                                class="absolute -inset-1 bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl blur opacity-30 group-hover:opacity-50 transition-opacity -z-10">
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </form>

    </div>

    <x-slot:footer>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const imageInputs = document.querySelectorAll('input[type="file"]');

                imageInputs.forEach(input => {
                    input.addEventListener('change', function(e) {
                        const file = e.target.files[0];
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = function(event) {
                                const wrapper = input.closest('.border-2');
                                const imgEl = wrapper ? wrapper.querySelector('img') : null;
                                if (imgEl) {
                                    imgEl.src = event.target.result;
                                    imgEl.classList.remove('hidden');
                                } else {
                                    const icon = wrapper.querySelector('.fa-image');
                                    if (icon) {
                                        const newImg = document.createElement('img');
                                        newImg.src = event.target.result;
                                        newImg.className =
                                            'h-16 object-contain mx-auto mb-2 rounded-lg';
                                        icon.parentElement.insertBefore(newImg, icon);
                                        icon.remove();
                                    }
                                }
                            }
                            reader.readAsDataURL(file);
                        }
                    });
                });

                const metaDesc = document.querySelector('textarea[name="metaDescription"]');

                function addCharCounter(element, maxLength) {
                    if (!element) return;

                    const wrapper = element.parentElement;
                    const counter = document.createElement('div');
                    counter.className = 'text-xs text-gray-500 dark:text-slate-400 mt-1 text-right';
                    wrapper.appendChild(counter);

                    function updateCounter() {
                        const length = element.value.length;
                        counter.innerHTML = `<i class="fa-solid fa-text-width mr-1"></i>${length}/${maxLength} ký tự`;

                        if (length > maxLength * 0.9) {
                            counter.classList.add('text-amber-600', 'dark:text-amber-400', 'font-medium');
                            counter.classList.remove('text-gray-500', 'dark:text-slate-400');
                        } else {
                            counter.classList.remove('text-amber-600', 'dark:text-amber-400', 'font-medium');
                            counter.classList.add('text-gray-500', 'dark:text-slate-400');
                        }
                    }

                    element.addEventListener('input', updateCounter);
                    updateCounter();
                }

                addCharCounter(metaDesc, 160);

            });
        </script>

        <style>
            @keyframes slide-in-right {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }

                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }

            @keyframes slide-out-right {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }

                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }

            .animate-slide-in-right {
                animation: slide-in-right 0.3s ease-out;
            }
        </style>
    </x-slot:footer>
</x-layout-admin>
