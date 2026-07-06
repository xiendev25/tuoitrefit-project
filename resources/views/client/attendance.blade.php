<x-layout-app>
    <x-slot:title>Điểm danh hoạt động</x-slot:title>

    <section class="min-h-screen py-12 md:py-20 bg-slate-50 dark:bg-slate-950">
        <div class="container mx-auto px-4 max-w-2xl">
            
            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 text-white rounded-2xl shadow-lg shadow-blue-600/30 mb-6 rotate-3">
                    <i class="fa-solid fa-qrcode text-3xl"></i>
                </div>
                <h1 class="text-3xl font-black text-slate-900 dark:text-white mb-2">Điểm danh Nhanh</h1>
                <p class="text-slate-500">Hệ thống ghi nhận tham gia hoạt động tự động</p>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-[2.5rem] shadow-xl border border-slate-100 dark:border-slate-800 p-6 md:p-10 relative overflow-hidden">
                {{-- Top Line --}}
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-500 via-indigo-500 to-blue-500"></div>

                {{-- FORM TRA CỨU SINH VIÊN (Bước 1) --}}
                <form id="lookupForm" action="{{ route('attendanceStore') }}" method="GET" class="mb-8">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Mã số sinh viên</label>
                    <div class="relative">
                        <input type="text" name="code" id="student_code_input" 
                            value="{{ old('code', $code ?? '') }}" 
                            placeholder="Nhập 10 số..." 
                            class="w-full pl-5 pr-12 py-4 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-blue-500 rounded-2xl outline-none font-bold text-xl tracking-widest transition-all uppercase"
                            maxlength="10" inputmode="numeric" autocomplete="off" />
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                    </div>
                </form>

                @if (session('error') || session('success'))
                    <div class="mb-8">
                        @if (session('error')) <x-alert type="error" title="Lỗi" :message="session('error')" /> @endif
                        @if (session('success')) <x-alert type="success" title="Thành công" :message="session('success')" /> @endif
                    </div>
                @endif

                @if (empty($code))
                    <div class="text-center py-8">
                        <p class="text-sm text-slate-400">Vui lòng nhập MSSV để tiếp tục.</p>
                    </div>
                @else
                    @if (!empty($student))
                        {{-- THÔNG TIN SINH VIÊN (Bước 2) --}}
                        <div class="flex items-center gap-4 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-2xl border border-blue-100 dark:border-blue-800 mb-8">
                            <div class="w-12 h-12 bg-blue-600 text-white rounded-xl flex items-center justify-center font-bold text-xl shrink-0">
                                {{ strtoupper(mb_substr($student->full_name, 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 dark:text-white">{{ $student->full_name }}</h3>
                                <p class="text-xs text-slate-500 font-mono">{{ $student->student_code }} - {{ $student->class }}</p>
                            </div>
                        </div>

                        {{-- FORM ĐIỂM DANH CHÍNH (Bước 3) --}}
                        <form id="attendanceForm" action="{{ route('attendanceStore') }}" method="POST" class="space-y-6">
                            @csrf
                            <input type="hidden" name="student_code" value="{{ $code }}">
                            
                            {{-- Chọn Hoạt động --}}
                            <div>
                                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2 ml-1">Chọn hoạt động <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <select name="activity_id" id="activity" required
                                        class="w-full pl-5 pr-10 py-4 bg-slate-50 dark:bg-slate-800 border-2 border-transparent focus:border-blue-500 rounded-2xl outline-none font-semibold appearance-none cursor-pointer">
                                        <option value="">-- Hoạt động đang diễn ra --</option>
                                        @foreach ($activities as $row)
                                            <option value="{{ $row->id }}">{{ $row->activity_name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </div>
                                </div>
                            </div>

                            {{-- Hidden Inputs --}}
                            <input type="hidden" id="location" name="location">
                            <input type="hidden" id="distance" name="distance">

                            {{-- QR Code (Hiển thị to ở giữa) --}}
                            <div class="flex flex-col items-center justify-center p-6 bg-white border-2 border-dashed border-slate-200 dark:bg-slate-800 dark:border-slate-700 rounded-3xl">
                                <label class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Mã QR Định danh</label>
                                <div id="qrcode" class="bg-white p-3 rounded-xl shadow-sm mb-3"></div>
                                <span class="text-lg font-black font-mono text-slate-700 dark:text-slate-300 tracking-[0.2em]">{{ $code }}</span>
                            </div>

                            {{-- Location Status --}}
                            <div id="distanceInfo" class="bg-slate-50 dark:bg-slate-800 p-4 rounded-2xl border border-slate-100 dark:border-slate-700 transition-all flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-slate-200 dark:bg-slate-700 flex items-center justify-center text-slate-500 shrink-0">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div>
                                    <span class="font-bold text-sm text-slate-700 dark:text-slate-300 block">Trạng thái vị trí</span>
                                    <p class="text-xs text-slate-500 flex items-center gap-2">
                                        <i class="fa-solid fa-spinner fa-spin"></i> Đang lấy tọa độ...
                                    </p>
                                </div>
                            </div>

                            {{-- Turnstile Captcha --}}
                            <div class="flex justify-center py-2 overflow-hidden">
                                <div class="cf-turnstile" data-sitekey="0x4AAAAAACKpfjl4mrhzPr1j" data-theme="light" data-callback="onTurnstileSuccess" data-expired-callback="onTurnstileExpired"></div>
                            </div>

                            {{-- Submit Button --}}
                            <button type="submit" 
                                class="w-full py-5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white font-black rounded-2xl shadow-xl shadow-blue-500/30 flex items-center justify-center gap-3 transition-all disabled:opacity-50 disabled:cursor-not-allowed transform active:scale-95 text-lg" 
                                disabled>
                                <span>XÁC NHẬN ĐIỂM DANH</span>
                                <i class="fa-solid fa-paper-plane"></i>
                            </button>
                            <p class="text-center text-xs text-slate-400 px-4">
                                * Nút điểm danh sẽ sáng khi có đủ: <b>Vị trí</b> hợp lệ và <b>Captcha</b>.
                            </p>
                        </form>
                    @endif
                @endif
            </div>
        </div>
    </section>

    <x-slot:footer>
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
        <script>
            // Biến toàn cục kiểm tra điều kiện
            var hasCaptcha = false;
            
            window.onTurnstileSuccess = function(token) { hasCaptcha = true; checkAllConditions(); };
            window.onTurnstileExpired = function() { hasCaptcha = false; checkAllConditions(); };

            // Logic Fingerprint (Giữ nguyên logic cũ)
            function getCanvasFingerprint() {
                try {
                    const canvas = document.createElement("canvas");
                    canvas.width = 200; canvas.height = 50;
                    const ctx = canvas.getContext("2d");
                    ctx.textBaseline = "top"; ctx.font = "16px 'Arial'";
                    ctx.fillStyle = "#f60"; ctx.fillText("HITC ATTENDANCE", 2, 2);
                    ctx.fillStyle = "rgba(0, 0, 255, 0.5)"; ctx.fillRect(10, 20, 100, 10);
                    return canvas.toDataURL();
                } catch (e) { return null; }
            }
            function getWebGLFingerprint() {
                try {
                    const canvas = document.createElement("canvas");
                    const gl = canvas.getContext("webgl") || canvas.getContext("experimental-webgl");
                    if (!gl) return null;
                    const debugInfo = gl.getExtension("WEBGL_debug_renderer_info");
                    return [
                        gl.getParameter(debugInfo.UNMASKED_VENDOR_WEBGL) || "",
                        gl.getParameter(debugInfo.UNMASKED_RENDERER_WEBGL) || "",
                        gl.getParameter(gl.MAX_TEXTURE_SIZE)
                    ].join("::");
                } catch (e) { return null; }
            }
            async function sha256(str) {
                if (!window.crypto || !window.crypto.subtle) return null;
                const encoder = new TextEncoder();
                const data = encoder.encode(str);
                const hashBuffer = await crypto.subtle.digest("SHA-256", data);
                return Array.from(new Uint8Array(hashBuffer)).map(b => b.toString(16).padStart(2, "0")).join("");
            }
            async function getDeviceFingerprint() {
                const canvas = getCanvasFingerprint();
                const webgl = getWebGLFingerprint();
                const ua = navigator.userAgent || "";
                const screenRes = (window.screen ? (screen.width + "x" + screen.height) : "");
                if (!canvas || !webgl || !ua || !screenRes) return null;
                return await sha256([canvas, webgl, ua, screenRes].join("###"));
            }

            document.addEventListener('DOMContentLoaded', () => {
                // Auto submit tra cứu
                const formLookup = document.getElementById('lookupForm');
                const input = document.getElementById('student_code_input');
                if (formLookup && input) {
                    input.addEventListener('input', () => {
                        input.value = input.value.replace(/\D/g, '').slice(0, 10);
                        if (input.value.length === 10) formLookup.submit();
                    });
                }

                // Logic Điểm danh
                const attendanceForm = document.getElementById('attendanceForm');
                let hasFingerprint = false;
                let hasLocation = false;

                window.checkAllConditions = function() {
                    if (!attendanceForm) return;
                    const btn = attendanceForm.querySelector('button[type="submit"]');
                    if (btn) btn.disabled = !(hasFingerprint && hasLocation && hasCaptcha);
                };

                if (attendanceForm) {
                    // 1. Get Fingerprint
                    getDeviceFingerprint().then(fp => {
                        if (fp) {
                            let hidden = document.createElement('input');
                            hidden.type = 'hidden'; hidden.name = 'device_fingerprint'; hidden.value = fp;
                            attendanceForm.appendChild(hidden);
                            hasFingerprint = true;
                        } else {
                            alert('Không thể xác thực thiết bị.');
                        }
                        checkAllConditions();
                    });

                    // 2. Generate QR (SIZE LỚN HƠN Ở ĐÂY)
                    @if (!empty($code))
                        const qrDiv = document.getElementById('qrcode');
                        if (qrDiv) {
                            // Tự động tính toán kích thước tối ưu nhưng không quá to
                            const size = Math.min(window.innerWidth - 80, 220); 
                            new QRCode(qrDiv, { 
                                text: "{{ $code }}", 
                                width: size, 
                                height: size,
                                colorDark : "#000000",
                                colorLight : "#ffffff",
                                correctLevel : QRCode.CorrectLevel.H
                            });
                        }
                    @endif

                    // 3. Get Location
                    if (!navigator.geolocation) {
                        renderLocError("Trình duyệt không hỗ trợ");
                    } else {
                        navigator.geolocation.getCurrentPosition((pos) => {
                            const college = { lat: 10.8307, lon: 106.7724 }; // Tọa độ trường
                            const user = { lat: pos.coords.latitude, lon: pos.coords.longitude };
                            
                            const R = 6371; 
                            const dLat = (college.lat - user.lat) * Math.PI / 180;
                            const dLon = (college.lon - user.lon) * Math.PI / 180;
                            const a = Math.sin(dLat/2)**2 + Math.cos(user.lat * Math.PI / 180) * Math.cos(college.lat * Math.PI / 180) * Math.sin(dLon/2)**2;
                            const dist = R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));

                            document.getElementById('location').value = `${user.lat},${user.lon}`;
                            document.getElementById('distance').value = dist.toFixed(4);
                            
                            // Update UI
                            const div = document.getElementById('distanceInfo');
                            if(div) {
                                div.innerHTML = `
                                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                        <i class="fa-solid fa-check"></i>
                                    </div>
                                    <div>
                                        <span class="font-bold text-sm text-slate-700 dark:text-slate-300 block">Vị trí hợp lệ</span>
                                        <p class="text-xs text-slate-500">Cách trường: <strong>${dist.toFixed(2)} km</strong></p>
                                    </div>
                                `;
                                div.classList.remove('bg-slate-50', 'dark:bg-slate-800');
                                div.classList.add('border-emerald-200', 'bg-emerald-50', 'dark:bg-emerald-900/10', 'dark:border-emerald-800');
                            }
                            hasLocation = true;
                            checkAllConditions();

                        }, (err) => {
                            renderLocError("Vui lòng bật GPS");
                        }, { enableHighAccuracy: true, timeout: 10000 });
                    }
                }

                function renderLocError(msg) {
                    const div = document.getElementById('distanceInfo');
                    if(div) {
                        div.innerHTML = `
                            <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-xmark"></i>
                            </div>
                            <div>
                                <span class="font-bold text-sm text-rose-600 block">Lỗi vị trí</span>
                                <p class="text-xs text-rose-500">${msg}</p>
                            </div>
                        `;
                        div.classList.remove('bg-slate-50', 'dark:bg-slate-800');
                        div.classList.add('border-rose-200', 'bg-rose-50', 'dark:bg-rose-900/10', 'dark:border-rose-800');
                    }
                    hasLocation = false;
                    checkAllConditions();
                }
            });
        </script>
    </x-slot:footer>
</x-layout-app>