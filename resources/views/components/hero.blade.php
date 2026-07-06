<section id="home" class="relative pt-10 pb-20 lg:pt-24 lg:pb-32 overflow-hidden">
    <div class="container mx-auto px-4 relative z-10">
        <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">
            
            {{-- Text Content (Giữ nguyên) --}}
            <div class="flex-1 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 text-sm font-bold mb-8 shadow-sm border border-blue-100 dark:border-blue-800">
                    <span class="flex h-2 w-2 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                    </span>
                    Hệ thống quản lý hoạt động Đoàn - Hội
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-slate-900 dark:text-white leading-[1.15] mb-6 tracking-tight">
                    Tuổi Trẻ <span class="text-blue-600">FIT</span> <br>
                    Tiên phong <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">Chuyển đổi số</span>
                </h1>

                <p class="text-lg text-slate-600 dark:text-slate-400 mb-10 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    Khoa Công Nghệ Thông Tin – Trường Cao Đẳng Công Thương TP.HCM.<br>
                    Nền tảng hỗ trợ sinh viên tra cứu điểm rèn luyện và đăng ký tham gia hoạt động nhanh chóng.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                    <a href="{{ route('find') }}" 
                       class="w-full sm:w-auto px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-2xl shadow-xl shadow-blue-500/20 transition-all hover:-translate-y-1">
                        <i class="fas fa-search mr-2"></i> Tra cứu điểm
                    </a>
                    <a href="{{ route('attendance') }}" 
                       class="w-full sm:w-auto px-8 py-4 bg-white dark:bg-slate-800 text-slate-700 dark:text-white font-bold rounded-2xl border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 transition-all">
                        <i class="fas fa-qrcode mr-2 text-blue-500"></i> Điểm danh
                    </a>
                </div>

                <div class="mt-8 text-sm font-medium text-slate-400">
                    <a href="#notifications" class="hover:text-blue-500 transition-colors inline-flex items-center gap-1">
                        Xem thông báo mới <i class="fas fa-arrow-down animate-bounce"></i>
                    </a>
                </div>
            </div>

            {{-- Slider Visual --}}
            <div class="flex-1 relative w-full max-w-lg lg:max-w-full">
                {{-- Decorative Blobs --}}
                <div class="absolute -top-10 -right-10 w-72 h-72 bg-blue-400/20 rounded-full blur-3xl mix-blend-multiply dark:mix-blend-normal"></div>
                <div class="absolute -bottom-10 -left-10 w-72 h-72 bg-purple-400/20 rounded-full blur-3xl mix-blend-multiply dark:mix-blend-normal"></div>
                
                {{-- Slider Frame --}}
                <div class="relative bg-white dark:bg-slate-900 rounded-[2.5rem] p-4 shadow-2xl border border-slate-100 dark:border-slate-800 transform rotate-2 hover:rotate-0 transition-transform duration-500">
                    
                    {{-- Container Slides --}}
                    <div id="hero-slider" class="aspect-[4/3] rounded-[2rem] bg-slate-100 dark:bg-slate-800 overflow-hidden relative group">
                        
                        {{-- SLIDE 1 --}}
                        <div class="hero-slide absolute inset-0 transition-opacity duration-1000 opacity-100 z-10" data-index="0">
                            <img src="https://69a7b62262aea864baccf2ba.imgix.net/555594938_122177046626560840_4805419078416512724_n.jpg?w=2048&h=1367&ar=2048%3A1367" 
                                 alt="Đoàn thanh niên - Hội sinh viên" 
                                 class="object-cover w-full h-full">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
                            <div class="absolute bottom-6 left-6 text-white pr-6">
                                <div class="text-xs font-bold uppercase tracking-wider mb-1 opacity-80 text-yellow-400">Đoàn thanh niên - Hội sinh viên</div>
                            </div>
                        </div>

                        {{-- SLIDE 2 --}}
                        <div class="hero-slide absolute inset-0 transition-opacity duration-1000 opacity-0 z-0" data-index="1">
                            <img src="https://69a7b62262aea864baccf2ba.imgix.net/514008619_122161848056560840_2620895088620271474_n.jpg?w=1920&h=1280&ar=1920%3A1280" 
                                 alt="Đoàn thanh niên - Hội sinh viên" 
                                 class="object-cover w-full h-full">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
                            <div class="absolute bottom-6 left-6 text-white pr-6">
                                <div class="text-xs font-bold uppercase tracking-wider mb-1 opacity-80 text-cyan-400">Đoàn thanh niên - Hội sinh viên</div>
                            </div>
                        </div>

                        {{-- SLIDE 3 --}}
                        <div class="hero-slide absolute inset-0 transition-opacity duration-1000 opacity-0 z-0" data-index="2">
                            <img src="https://scontent.fsgn2-11.fna.fbcdn.net/v/t39.30808-6/586003442_122184105638560840_8802910918996630320_n.jpg?_nc_cat=105&ccb=1-7&_nc_sid=13d280&_nc_eui2=AeEY6fqonqSLHMyfuCNt31_ElhqIyATJwLuWGojIBMnAu2E9tTCSpTAM0sWRK0MEGQKRt7CyM_bzGf1tjYKDbUU1&_nc_ohc=dachuL65nOwQ7kNvwH5pUlR&_nc_oc=AdkNKq2NSwujmNC7QbGkyxL3r89kUtWyIco2WosJ_7cNgV74pRMzB606l1wGueGyOwyq1904v3YfIaGyh_8PsHKV&_nc_zt=23&_nc_ht=scontent.fsgn2-11.fna&_nc_gid=L6rgrl0uN1gNxsQgIoFmtg&_nc_ss=8&oh=00_Afw6moitTusGAFoRAOz-vvd-OashsEnmRs4B2LCe0fU9RA&oe=69AD8AAD" 
                                 alt="Đoàn thanh niên - Hội sinh viên" 
                                 class="object-cover w-full h-full">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
                            <div class="absolute bottom-6 left-6 text-white pr-6">
<div class="text-xs font-bold uppercase tracking-wider mb-1 opacity-80 text-yellow-400">Đoàn thanh niên - Hội sinh viên</div>
                            </div>
                        </div>

                        {{-- SLIDE 4 --}}
                        <div class="hero-slide absolute inset-0 transition-opacity duration-1000 opacity-0 z-0" data-index="3">
                            <img src="https://scontent.fsgn2-4.fna.fbcdn.net/v/t39.30808-6/585356074_122183950328560840_5894971488653419727_n.jpg?_nc_cat=101&ccb=1-7&_nc_sid=13d280&_nc_eui2=AeEo2KNhgc_JiFkrhLS5JAHZgt7fGCA0p4KC3t8YIDSngqlskp14HIr2lfQyS1GwV9vVUcjzVbUhwGKMGsNfpBpF&_nc_ohc=n6b0-3pcpaYQ7kNvwFkH-13&_nc_oc=AdnobmpSsrjoSbOaz3o2FDZSc-gKlzgqYlarD8VStC8OR7X8s6I6HYbftnticDmYdsYdWKr3PStWLZ2zDy5I2Wad&_nc_zt=23&_nc_ht=scontent.fsgn2-4.fna&_nc_gid=_mq68iHplXt9UXBfJZFSRA&_nc_ss=8&oh=00_AfzugbuBHzFYEsvJoWLN1rPl3g_jWVz2ys1UZSRWuZbsjA&oe=69AD7C1A" 
                                 alt="Đoàn thanh niên - Hội sinh viên" 
                                 class="object-cover w-full h-full">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
                            <div class="absolute bottom-6 left-6 text-white pr-6">
                                <div class="text-xs font-bold uppercase tracking-wider mb-1 opacity-80 text-cyan-400">Đoàn thanh niên - Hội sinh viên</div>
                            </div>
                        </div>

                        {{-- SLIDE 5 --}}
                        <div class="hero-slide absolute inset-0 transition-opacity duration-1000 opacity-0 z-0" data-index="4">
                            <img src="https://scontent.fsgn2-7.fna.fbcdn.net/v/t39.30808-6/584593431_122183948702560840_8072555380006280412_n.jpg?_nc_cat=108&ccb=1-7&_nc_sid=13d280&_nc_eui2=AeFPG6MavQhQCmWV6TNHnYf0GosgAu8I-boaiyAC7wj5utMNTvdHooLR5Eap7F3RdPoQoNArVpQyxAYkfu2t6OJY&_nc_ohc=GGImmv0l1wYQ7kNvwEY_oPC&_nc_oc=Adl0rygkhDd6qwSLdR3b5ZY1xRk_peHZPximtF42dI3LYT_evLNpJegdfgN-Reh0fIqF3n85BXu6cD7L8-N3TQts&_nc_zt=23&_nc_ht=scontent.fsgn2-7.fna&_nc_gid=zPP3Gxg4gyFd0OpvWm8QPA&_nc_ss=8&oh=00_AfzrWLh0fH15LHc-ad8V6o-A55lUKUuLvNT76mB31tNzDw&oe=69AD975A" 
                                 alt="Đoàn thanh niên - Hội sinh viên" 
                                 class="object-cover w-full h-full">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 to-transparent"></div>
                            <div class="absolute bottom-6 left-6 text-white pr-6">
<div class="text-xs font-bold uppercase tracking-wider mb-1 opacity-80 text-yellow-400">Đoàn thanh niên - Hội sinh viên</div>
                            </div>
                        </div>

                        {{-- Indicators (Dấu chấm tròn) --}}
                        <div class="absolute bottom-6 right-6 z-20 flex gap-2">
                            <button class="indicator w-2 h-2 rounded-full bg-white transition-all duration-300 w-6" onclick="changeSlide(0)"></button>
                            <button class="indicator w-2 h-2 rounded-full bg-white/40 hover:bg-white transition-all duration-300" onclick="changeSlide(1)"></button>
                            <button class="indicator w-2 h-2 rounded-full bg-white/40 hover:bg-white transition-all duration-300" onclick="changeSlide(2)"></button>
                            <button class="indicator w-2 h-2 rounded-full bg-white/40 hover:bg-white transition-all duration-300" onclick="changeSlide(3)"></button>
                            <button class="indicator w-2 h-2 rounded-full bg-white/40 hover:bg-white transition-all duration-300" onclick="changeSlide(4)"></button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Script xử lý Slider (Vanilla JS nhẹ, không cần thư viện) --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const slides = document.querySelectorAll('.hero-slide');
        const indicators = document.querySelectorAll('.indicator');
        let currentIndex = 0;
        let slideInterval;

        function showSlide(index) {
            // Reset opacity slides
            slides.forEach((slide, i) => {
                if (i === index) {
                    slide.classList.remove('opacity-0', 'z-0');
                    slide.classList.add('opacity-100', 'z-10');
                } else {
                    slide.classList.remove('opacity-100', 'z-10');
                    slide.classList.add('opacity-0', 'z-0');
                }
            });

            // Update indicators (Dấu chấm)
            indicators.forEach((dot, i) => {
                if (i === index) {
                    dot.classList.remove('bg-white/40', 'w-2');
                    dot.classList.add('bg-white', 'w-6'); // Active dot dài hơn
                } else {
                    dot.classList.remove('bg-white', 'w-6');
                    dot.classList.add('bg-white/40', 'w-2');
                }
            });

            currentIndex = index;
        }

        function nextSlide() {
            let newIndex = (currentIndex + 1) % slides.length;
            showSlide(newIndex);
        }

        // Tự động chạy mỗi 4 giây
        function startTimer() {
            slideInterval = setInterval(nextSlide, 4000);
        }

        startTimer();

        // Gắn sự kiện click cho các dấu chấm
        window.changeSlide = function(index) {
            clearInterval(slideInterval); // Dừng timer khi click thủ công
            showSlide(index);
            startTimer(); // Chạy lại timer
        };
    });
</script>